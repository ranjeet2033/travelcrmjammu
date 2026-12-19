/* Compact ISO-18004 QR Code SVG Renderer (Byte mode, ECC Level L/M) for offline TOTP URIs */
(function (global) {
    'use strict';

    var EXP = new Array(512);
    var LOG = new Array(256);
    (function initGalois() {
        var x = 1;
        for (var i = 0; i < 255; i++) {
            EXP[i] = x;
            LOG[x] = i;
            x <<= 1;
            if (x & 0x100) x ^= 0x11d;
        }
        for (var j = 255; j < 512; j++) EXP[j] = EXP[j - 255];
    })();

    function gfMul(a, b) {
        return (a === 0 || b === 0) ? 0 : EXP[LOG[a] + LOG[b]];
    }

    function polyMul(p, q) {
        var res = new Array(p.length + q.length - 1).fill(0);
        for (var i = 0; i < p.length; i++) {
            for (var j = 0; j < q.length; j++) {
                res[i + j] ^= gfMul(p[i], q[j]);
            }
        }
        return res;
    }

    function rsGenPoly(ecLen) {
        var poly = [1];
        for (var i = 0; i < ecLen; i++) {
            poly = polyMul(poly, [1, EXP[i]]);
        }
        return poly;
    }

    function rsEncode(data, ecLen) {
        var gen = rsGenPoly(ecLen);
        var buf = data.slice().concat(new Array(ecLen).fill(0));
        for (var i = 0; i < data.length; i++) {
            var factor = buf[i];
            if (factor !== 0) {
                for (var j = 0; j < gen.length; j++) {
                    buf[i + j] ^= gfMul(gen[j], factor);
                }
            }
        }
        return buf.slice(data.length);
    }

    // Version capacities & EC block specs for ECC Level L (versions 1..10)
    // [totalCodewords, ecCodewordsPerBlock, group1Blocks, group1Data, group2Blocks, group2Data]
    var VERSIONS_L = [
        null,
        [26, 7, 1, 19, 0, 0],
        [44, 10, 1, 34, 0, 0],
        [70, 15, 1, 55, 0, 0],
        [100, 20, 1, 80, 0, 0],
        [134, 26, 1, 108, 0, 0],
        [172, 18, 2, 68, 0, 0],
        [196, 20, 2, 78, 0, 0],
        [242, 24, 2, 97, 0, 0],
        [292, 30, 2, 116, 0, 0],
        [346, 18, 2, 68, 2, 69]
    ];

    var ALIGN_POS = [
        null, [], [6, 18], [6, 22], [6, 26], [6, 30], [6, 34],
        [6, 22, 38], [6, 24, 42], [6, 26, 46], [6, 28, 50]
    ];

    function utf8Bytes(str) {
        var bytes = [];
        for (var i = 0; i < str.length; i++) {
            var c = str.charCodeAt(i);
            if (c < 0x80) bytes.push(c);
            else if (c < 0x800) bytes.push(0xc0 | (c >> 6), 0x80 | (c & 0x3f));
            else bytes.push(0xe0 | (c >> 12), 0x80 | ((c >> 6) & 0x3f), 0x80 | (c & 0x3f));
        }
        return bytes;
    }

    function encodeData(bytes) {
        var version = 1;
        while (version <= 10) {
            var spec = VERSIONS_L[version];
            var totalData = spec[2] * spec[3] + spec[4] * spec[5];
            var ccBits = version <= 9 ? 8 : 16;
            if ((4 + ccBits + bytes.length * 8) <= totalData * 8) break;
            version++;
        }
        if (version > 10) throw new Error('QR payload too long');

        var spec = VERSIONS_L[version];
        var totalData = spec[2] * spec[3] + spec[4] * spec[5];
        var bits = [];
        function pushBits(val, len) {
            for (var i = len - 1; i >= 0; i--) bits.push((val >> i) & 1);
        }

        pushBits(4, 4); // Byte mode
        pushBits(bytes.length, version <= 9 ? 8 : 16);
        for (var i = 0; i < bytes.length; i++) pushBits(bytes[i], 8);
        for (var t = 0; t < 4 && bits.length < totalData * 8; t++) bits.push(0);
        while (bits.length % 8 !== 0) bits.push(0);

        var codewords = [];
        for (var b = 0; b < bits.length; b += 8) {
            var cw = 0;
            for (var k = 0; k < 8; k++) cw = (cw << 1) | bits[b + k];
            codewords.push(cw);
        }
        var pad = [0xec, 0x11], pi = 0;
        while (codewords.length < totalData) {
            codewords.push(pad[pi % 2]);
            pi++;
        }

        var blocks = [], ecBlocks = [], offset = 0;
        for (var g1 = 0; g1 < spec[2]; g1++) {
            var d1 = codewords.slice(offset, offset + spec[3]);
            offset += spec[3];
            blocks.push(d1);
            ecBlocks.push(rsEncode(d1, spec[1]));
        }
        for (var g2 = 0; g2 < spec[4]; g2++) {
            var d2 = codewords.slice(offset, offset + spec[5]);
            offset += spec[5];
            blocks.push(d2);
            ecBlocks.push(rsEncode(d2, spec[1]));
        }

        var finalBytes = [];
        var maxData = Math.max(spec[3], spec[5]);
        for (var col = 0; col < maxData; col++) {
            for (var blk = 0; blk < blocks.length; blk++) {
                if (col < blocks[blk].length) finalBytes.push(blocks[blk][col]);
            }
        }
        for (var ecol = 0; ecol < spec[1]; ecol++) {
            for (var eblk = 0; eblk < ecBlocks.length; eblk++) {
                finalBytes.push(ecBlocks[eblk][ecol]);
            }
        }

        return { version: version, bytes: finalBytes };
    }

    function buildMatrix(text) {
        var encoded = encodeData(utf8Bytes(text));
        var version = encoded.version;
        var size = version * 4 + 17;
        var grid = Array.from({ length: size }, function () { return new Array(size).fill(null); });
        var reserved = Array.from({ length: size }, function () { return new Array(size).fill(false); });

        function setMod(r, c, val, isReserved) {
            if (r < 0 || r >= size || c < 0 || c >= size) return;
            grid[r][c] = val ? 1 : 0;
            if (isReserved) reserved[r][c] = true;
        }

        function drawFinder(r, c) {
            for (var dr = -1; dr <= 7; dr++) {
                for (var dc = -1; dc <= 7; dc++) {
                    var rr = r + dr, cc = c + dc;
                    if (rr < 0 || rr >= size || cc < 0 || cc >= size) continue;
                    var on = (dr >= 0 && dr <= 6 && dc >= 0 && dc <= 6) &&
                        (dr === 0 || dr === 6 || dc === 0 || dc === 6 || (dr >= 2 && dr <= 4 && dc >= 2 && dc <= 4));
                    setMod(rr, cc, on, true);
                }
            }
        }

        drawFinder(0, 0);
        drawFinder(0, size - 7);
        drawFinder(size - 7, 0);

        // Timing patterns
        for (var i = 8; i < size - 8; i++) {
            setMod(6, i, i % 2 === 0, true);
            setMod(i, 6, i % 2 === 0, true);
        }

        // Alignment patterns
        var pos = ALIGN_POS[version];
        for (var ai = 0; ai < pos.length; ai++) {
            for (var aj = 0; aj < pos.length; aj++) {
                var ar = pos[ai], ac = pos[aj];
                if (reserved[ar][ac]) continue;
                for (var dr = -2; dr <= 2; dr++) {
                    for (var dc = -2; dc <= 2; dc++) {
                        var on = Math.abs(dr) === 2 || Math.abs(dc) === 2 || (dr === 0 && dc === 0);
                        setMod(ar + dr, ac + dc, on, true);
                    }
                }
            }
        }

        // Reserve format info + dark module
        for (var f = 0; f < 9; f++) {
            if (f !== 6) {
                reserved[8][f] = true;
                reserved[f][8] = true;
            }
        }
        for (var f2 = 0; f2 < 8; f2++) {
            reserved[8][size - 1 - f2] = true;
            reserved[size - 1 - f2][8] = true;
        }
        setMod(size - 8, 8, true, true);

        // Place data bits
        var bitIdx = 0, totalBits = encoded.bytes.length * 8;
        var dirUp = true;
        for (var col = size - 1; col > 0; col -= 2) {
            if (col === 6) col--;
            for (var rowStep = 0; rowStep < size; rowStep++) {
                var r = dirUp ? (size - 1 - rowStep) : rowStep;
                for (var cOffset = 0; cOffset < 2; cOffset++) {
                    var c = col - cOffset;
                    if (reserved[r][c]) continue;
                    var bit = 0;
                    if (bitIdx < totalBits) {
                        bit = (encoded.bytes[bitIdx >> 3] >> (7 - (bitIdx & 7))) & 1;
                        bitIdx++;
                    }
                    // Mask pattern 0: (r + c) % 2 === 0
                    if ((r + c) % 2 === 0) bit ^= 1;
                    grid[r][c] = bit;
                }
            }
            dirUp = !dirUp;
        }

        // Format info for ECC Level L (01) + Mask 0 (000) => 15-bit BCH: 111011111000100
        var fmt = '111011111000100';
        var coords1 = [[8,0],[8,1],[8,2],[8,3],[8,4],[8,5],[8,7],[8,8],[7,8],[5,8],[4,8],[3,8],[2,8],[1,8],[0,8]];
        var coords2 = [[size-1,8],[size-2,8],[size-3,8],[size-4,8],[size-5,8],[size-6,8],[size-7,8],[8,size-8],[8,size-7],[8,size-6],[8,size-5],[8,size-4],[8,size-3],[8,size-2],[8,size-1]];
        for (var fi = 0; fi < 15; fi++) {
            var v = fmt[fi] === '1' ? 1 : 0;
            grid[coords1[fi][0]][coords1[fi][1]] = v;
            grid[coords2[fi][0]][coords2[fi][1]] = v;
        }

        return grid;
    }

    global.renderQrSvg = function (container, text, pxSize) {
        if (!container || !text) return;
        var grid = buildMatrix(text);
        var n = grid.length;
        var quiet = 2;
        var total = n + quiet * 2;
        var size = pxSize || 190;
        var paths = [];
        for (var r = 0; r < n; r++) {
            for (var c = 0; c < n; c++) {
                if (grid[r][c] === 1) {
                    paths.push('M' + (c + quiet) + ',' + (r + quiet) + 'h1v1h-1z');
                }
            }
        }
        container.innerHTML =
            '<svg xmlns="http://www.w3.org/2000/svg" width="' + size + '" height="' + size + '" viewBox="0 0 ' + total + ' ' + total + '" shape-rendering="crispEdges">' +
            '<rect width="' + total + '" height="' + total + '" fill="#ffffff"/>' +
            '<path d="' + paths.join('') + '" fill="#1e293b"/>' +
            '</svg>';
    };
})(window);
