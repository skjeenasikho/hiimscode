(function () {
    'use strict';
    const MALE_FRONT_CHART = {
        1: { y: 7.5, screenLeftX: 46.0, screenRightX: 53.5, centerX: 49.6 },
        2: { y: 15.0, screenLeftX: 46.5, screenRightX: 53.0, centerX: 49.6 },
        3: { y: 19.8, screenLeftX: 37.0, screenRightX: 62.5, centerX: 49.6 },
        4: { y: 27.5, screenLeftX: 32.4, screenRightX: 66.8, centerX: 49.6 },
        5: { y: 40.0, screenLeftX: 30.0, screenRightX: 69.2, centerX: 49.6 },
        6: { y: 52.0, screenLeftX: 30.5, screenRightX: 68.8, centerX: 49.6 },
        7: { y: 27.0, screenLeftX: 44.0, screenRightX: 55.2, centerX: 49.6 },
        8: { y: 39.5, screenLeftX: 44.5, screenRightX: 54.8, centerX: 49.6 },
        9: { y: 44.0, screenLeftX: 43.5, screenRightX: 55.8, centerX: 49.6 },
        10: { y: 49.0, screenLeftX: 40.8, screenRightX: 58.4, centerX: 49.6 },
        11: { y: 59.5, screenLeftX: 41.6, screenRightX: 57.6, centerX: 49.6 },
        12: { y: 69.0, screenLeftX: 42.4, screenRightX: 56.8, centerX: 49.6 },
        13: { y: 79.0, screenLeftX: 41.4, screenRightX: 57.8, centerX: 49.6 },
        14: { y: 95.0, screenLeftX: 42.2, screenRightX: 57.0, centerX: 49.6 },
    };
    const MALE_BACK_CHART = {
        1: { y: 7.5, screenLeftX: 46.5, screenRightX: 54.0, centerX: 50.2 },
        2: { y: 15.0, screenLeftX: 47.0, screenRightX: 53.5, centerX: 50.2 },
        3: { y: 19.8, screenLeftX: 36.4, screenRightX: 63.6, centerX: 50.2 },
        4: { y: 27.5, screenLeftX: 32.6, screenRightX: 67.6, centerX: 50.2 },
        5: { y: 40.0, screenLeftX: 30.6, screenRightX: 69.8, centerX: 50.2 },
        6: { y: 52.0, screenLeftX: 31.0, screenRightX: 69.4, centerX: 50.2 },
        7: { y: 27.0, screenLeftX: 43.2, screenRightX: 56.8, centerX: 50.2 }, // shoulder-blade level
        8: { y: 38.0, screenLeftX: 44.5, screenRightX: 56.0, centerX: 50.2 }, // mid back
        9: { y: 42.5, screenLeftX: 45.0, screenRightX: 55.5, centerX: 50.2 }, // lumbar — clearly ABOVE buttocks
        10: { y: 51.0, screenLeftX: 42.8, screenRightX: 57.2, centerX: 50.2 }, // buttocks
        11: { y: 60.0, screenLeftX: 42.0, screenRightX: 58.0, centerX: 50.2 },
        12: { y: 69.0, screenLeftX: 42.6, screenRightX: 57.6, centerX: 50.2 },
        13: { y: 78.0, screenLeftX: 41.8, screenRightX: 58.6, centerX: 50.2 },
        14: { y: 94.0, screenLeftX: 43.2, screenRightX: 57.2, centerX: 50.2 },
    };
    const FEMALE_FRONT_CHART = {
        1: { y: 7.5, screenLeftX: 45.5, screenRightX: 53.0, centerX: 49.3 },
        2: { y: 15.0, screenLeftX: 46.5, screenRightX: 52.0, centerX: 49.3 },
        3: { y: 19.5, screenLeftX: 33.5, screenRightX: 65.5, centerX: 49.3 },
        4: { y: 27.0, screenLeftX: 31.8, screenRightX: 67.1, centerX: 49.3 },
        5: { y: 40.0, screenLeftX: 27.3, screenRightX: 71.4, centerX: 49.3 },
        6: { y: 52.0, screenLeftX: 24.3, screenRightX: 75.2, centerX: 49.3 },
        7: { y: 28.0, screenLeftX: 43.4, screenRightX: 55.3, centerX: 49.3 },
        8: { y: 40.0, screenLeftX: 44.5, screenRightX: 54.0, centerX: 49.3 },
        9: { y: 44.5, screenLeftX: 43.5, screenRightX: 55.0, centerX: 49.3 },
        10: { y: 49.0, screenLeftX: 40.3, screenRightX: 58.4, centerX: 49.3 },
        11: { y: 60.0, screenLeftX: 42.1, screenRightX: 56.6, centerX: 49.3 },
        12: { y: 68.0, screenLeftX: 42.6, screenRightX: 56.1, centerX: 49.3 },
        13: { y: 78.0, screenLeftX: 42.2, screenRightX: 56.2, centerX: 49.3 },
        14: { y: 95.5, screenLeftX: 43.1, screenRightX: 55.4, centerX: 49.3 },
    };
    const FEMALE_BACK_CHART = {
        1: { y: 7.5, screenLeftX: 45.5, screenRightX: 52.5, centerX: 49.1 },
        2: { y: 15.5, screenLeftX: 46.5, screenRightX: 52.0, centerX: 49.1 },
        3: { y: 19.5, screenLeftX: 36.0, screenRightX: 62.6, centerX: 49.1 },
        4: { y: 27.0, screenLeftX: 31.5, screenRightX: 67.0, centerX: 49.1 },
        5: { y: 40.0, screenLeftX: 27.0, screenRightX: 71.8, centerX: 49.1 },
        6: { y: 52.0, screenLeftX: 23.9, screenRightX: 74.8, centerX: 49.1 },
        7: { y: 27.0, screenLeftX: 41.9, screenRightX: 56.2, centerX: 49.1 }, // shoulder-blade level
        8: { y: 37.0, screenLeftX: 44.0, screenRightX: 55.0, centerX: 49.1 }, // mid back
        9: { y: 42.5, screenLeftX: 44.5, screenRightX: 54.5, centerX: 49.1 }, // lumbar — clearly ABOVE buttocks
        10: { y: 51.0, screenLeftX: 40.8, screenRightX: 57.8, centerX: 49.1 }, // buttocks
        11: { y: 60.0, screenLeftX: 41.0, screenRightX: 56.8, centerX: 49.1 },
        12: { y: 68.0, screenLeftX: 41.8, screenRightX: 56.1, centerX: 49.1 },
        13: { y: 78.0, screenLeftX: 41.4, screenRightX: 56.4, centerX: 49.1 },
        14: { y: 94.0, screenLeftX: 43.6, screenRightX: 53.9, centerX: 49.1 },
    };

    const GENITAL_TERMS = /private.?parts?|genital|\bpenis\b|scrotum|scrotal|testic(le|ular|les)?|vagina|vulva|pubic|urethra/i;

    /** Detect the 14-grid row from free text (specific terms take priority). */
    function detectBodyRow(text) {
        if (/shoulder.?blade|scapula/i.test(text)) return 3;
        if (/knee|kneecap|patella|popliteal/i.test(text)) return 12;
        if (/lower.?back|lumbar|sacr(um|al|o)|lumbosacral|tail.?bone|coccyx/i.test(text)) return 9;
        if (/shoulder|deltoid|armpit|axilla|collar.?bone|clavicle/i.test(text)) return 3;
        if (/upper.?arm|bicep|tricep/i.test(text)) return 4;
        if (/forearm|elbow/i.test(text)) return 5;
        if (/\bhands?\b|wrist|palm|finger|thumb/i.test(text)) return 6;
        if (/chest|sternum|\bribs?\b|pectoral|breast/i.test(text)) return 7;
        if (/abdomen|abdominal|stomach|belly|navel|umbilic/i.test(text)) return 8;
        // Perianal / anal / rectal complaints (hemorrhoids etc.) → buttocks region
        if (/peri.?anal|\banal\b|\banus\b|rect(al|um)|h(a?)emorrhoid|\bpiles\b|perine(um|al)|natal.?cleft/i.test(text)) return 10;
        // Genital / private-part complaints → groin (row 10, front view)
        if (GENITAL_TERMS.test(text)) return 10;
        if (/\bhips?\b|buttock|gluteal|glutes?\b|groin|pelvis|pelvic/i.test(text)) return 10;
        if (/thigh|upper.?leg|quadricep|femur|hamstring/i.test(text)) return 11;
        if (/\bcalf\b|calves|\bshins?\b|lower.?leg|tibia|fibula/i.test(text)) return 13;
        if (/\bfoot\b|\bfeet\b|ankle|\bsole\b|\btoes?\b|heel|plantar/i.test(text)) return 14;
        if (/neck|throat|cervical|nape/i.test(text)) return 2;
        if (/\bhead\b|face|skull|temple|jaw|forehead|\beyes?\b|\bears?\b/i.test(text)) return 1;
        if (/upper.?back|thoracic/i.test(text)) return 3;
        // "central/middle back" → MID back (row 8 sits at mid-back height on the
        // back view), NOT lower back — otherwise the mark lands at the hip line.
        if (/central.?(of.?)?(the.?)?back|centre.?(of.?)?(the.?)?back|center.?(of.?)?(the.?)?back|middle.?(of.?)?(the.?)?back|mid.?back|mid.?spine/i.test(text)) return 8;
        if (/\bback\b|spine|spinal|dorsal/i.test(text)) return 9; // generic "back" → lower back
        return null;
    }

    /**
     * Certain anatomy is only visible on one view; if text clearly indicates it,
     * override the AI-provided view (e.g. "lower back" can never be on the front).
     */
    function detectForcedView(text) {
        const backTerms = /lower.?back|lumbar|sacr(um|al|o)|spine|spinal|scapula|shoulder.?blade|buttock|gluteal|hamstring|popliteal|posterior|upper.?back|mid.?back|middle.?back|central.?back|dorsal|back.?of|back.?pain|peri.?anal|\banal\b|\banus\b|rect(al|um)|h(a?)emorrhoid|\bpiles\b|perine(um|al)|natal.?cleft|coccyx|tail.?bone/i.test(text);
        const frontTerms = /chest|sternum|pectoral|breast|abdomen|abdominal|stomach|belly|navel|umbilic|kneecap|patella|\bshins?\b|forehead|face|jaw|throat|anterior|front.?of|private.?parts?|genital|\bpenis\b|scrotum|scrotal|testic(le|ular|les)?|vagina|vulva|pubic|urethra/i.test(text);
        if (backTerms && !frontTerms) return "back";
        if (frontTerms && !backTerms) return "front";
        return null;
    }


    const paired = new Set([3, 4, 5, 6, 11, 12, 13, 14]);
    const norm = v => String(v ?? '').trim().toLowerCase();
    function resolve(item, gender) {
        if (!item || typeof item !== 'object') return [];
        let type = norm(item.markerType || item.type);
        if (['tenderness', 'pain/tenderness', 'pain / tenderness'].includes(type)) type = 'pain';
        if (!['pain', 'swelling', 'numbness'].includes(type)) return [];
        const code = Number(item.bodyCode);
        const validCode = Number.isInteger(code) && Math.floor(code / 10) >= 1 && Math.floor(code / 10) <= 14 && [1, 2].includes(code % 10);
        let row = validCode ? Math.floor(code / 10) : null;
        const description = [
            item.id,
            item.bodyRegion,
            item.bodyZone,
            item.site,
            item.notes
        ].filter(Boolean).join(' ').toLowerCase();
        if (!row) row = detectBodyRow(description);
        let view = detectForcedView(description) || norm(item.view);
        const x = item.xPercent ?? item.xPct ?? item.x;
        const y = item.yPercent ?? item.yPct ?? item.y;
        if (!row) {
            if (!['front', 'back'].includes(view) || ![x, y].every(v => ['number', 'string'].includes(typeof v) && String(v).trim() !== '' && Number.isFinite(Number(v)) && Number(v) >= 0 && Number(v) <= 100)) return [];
            return [{ ...item, view, markerType: type, xPercent: Number(x), yPercent: Number(y) }];
        }
        if (!['front', 'back'].includes(view)) view = row === 9 ? 'back' : 'front';
        let side = norm(item.bodyHalf);

        if (!['left', 'right', 'center'].includes(side)) {

            if (/\bleft\b/.test(description) &&
                !/\bright\b/.test(description)) {

                side = 'left';

            } else if (/\bright\b/.test(description) &&
                !/\bleft\b/.test(description)) {

                side = 'right';

            } else {

                side = validCode
                    ? (code % 10 === 1 ? 'left' : 'right')
                    : 'center';
            }
        }
        const isBilateral = item.bilateralSymmetry === true || /\bbilateral\b|\bboth\b/.test(description);
        // Do not infer bilateral involvement from unspecified laterality.
        if (paired.has(row) && side === 'center' && !isBilateral) {
            return [];
        }

        const sides = paired.has(row) &&
            side === 'center' &&
            isBilateral
            ? ['left', 'right']
            : [side];
        const female = norm(gender) === 'female';
        if (!female && norm(gender) !== 'male') return [];
        const chart = female ? (view === 'back' ? FEMALE_BACK_CHART : FEMALE_FRONT_CHART) : (view === 'back' ? MALE_BACK_CHART : MALE_FRONT_CHART);
        const point = chart[row];
        return sides.map(s => ({ ...item, view, markerType: type, bodyHalf: s, bodyCode: s === 'center' ? '' : row * 10 + (s === 'left' ? 1 : 2), xPercent: s === 'center' ? point.centerX : ((s === 'left') === (view === 'back') ? point.screenLeftX : point.screenRightX), yPercent: point.y }));
    }
    window.HiimsBodyMapping = { resolve: (items, gender) => Array.isArray(items) ? items.flatMap(item => resolve(item, gender)) : [] };
})();
