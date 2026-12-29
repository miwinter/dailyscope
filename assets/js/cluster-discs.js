/* Country markers: cluster sectors and square-root-scaled mention discs. */
(function (global) {
    'use strict';
    // [latitude, longitude]. Small-country coordinates from Google DSPL,
    // https://developers.google.com/public-data/docs/canonical/countries_csv
    // (CC BY 4.0). FR/US anchor their main landmass; CW/SX/XK use local anchors.
    const anchors = {
        "AD": [42.546245, 1.601554],
        "AG": [17.060816, -61.796428],
        "AS": [-14.270972, -170.132217],
        "AW": [12.52111, -69.968338],
        "BB": [13.193887, -59.543198],
        "BH": [25.930414, 50.637772],
        "BM": [32.321384, -64.75737],
        "BS": [25.03428, -77.39628],
        "CV": [16.002082, -24.013197],
        "CW": [12.17, -68.99],
        "DM": [15.414999, -61.370976],
        "FO": [61.892635, -6.911806],
        "FR": [46.6, 2.4],
        "GM": [13.443182, -15.310139],
        "GU": [13.444304, 144.793731],
        "HK": [22.396428, 114.109497],
        "IM": [54.236107, -4.548056],
        "JM": [18.109581, -77.297508],
        "KM": [-11.875001, 43.872219],
        "KN": [17.357822, -62.782998],
        "LC": [13.909444, -60.978893],
        "LI": [47.166, 9.555373],
        "LU": [49.815273, 6.129583],
        "MC": [43.750298, 7.412841],
        "MH": [7.131474, 171.184478],
        "MO": [22.198745, 113.543873],
        "MT": [35.937496, 14.375416],
        "MU": [-20.348404, 57.552152],
        "MV": [3.202778, 73.22068],
        "PW": [7.51498, 134.58252],
        "SB": [-9.64571, 160.156194],
        "SG": [1.352083, 103.819836],
        "SM": [43.94236, 12.457777],
        "SX": [18.04, -63.06],
        "TO": [-21.178986, -175.198242],
        "US": [39.8, -98.6],
        "VA": [41.902916, 12.453389],
        "VG": [18.420695, -64.639968],
        "VU": [-15.376706, 166.959158],
        "XK": [42.6, 20.9]
    };
    // Mentioned territories not present among source-country anchors.
    Object.assign(anchors, {
        NU: [-19.054445, -169.867233], TT: [10.691803, -61.222503],
        MP: [17.33083, 145.38469], NR: [-0.522778, 166.931503],
        PF: [-17.679742, -149.406843], TC: [21.694025, -71.797928],
        BQ: [12.18, -68.24], MF: [18.08, -63.05]
    });
    function sector(index, count) {
        return function (path, x, y, size) {
            path.moveTo(x, y);
            const start = -Math.PI / 2 + index * 2 * Math.PI / count;
            const angle = 2 * Math.PI / count;
            const steps = Math.ceil(angle / (Math.PI / 48));
            for (let i = 0; i <= steps; i++) {
                const a = start + angle * i / steps;
                path.lineTo(x + size * Math.cos(a), y + size * Math.sin(a));
            }
            return path.close();
        };
    }

    global.addClusterDiscs = function (map, clusters, sharedCountries, locale) {
        const mobile = global.matchMedia('(max-width: 640px)');
        const markerSeries = [];
        const markerRadius = () => mobile.matches ? 5.5 : 11;
        const countries = new Map();
        const features = global.anychart.maps.world.features;
        const geoIds = new Set(features.map(f => f.properties.id));
        const aliases = new Map();
        features.forEach(f => {
            aliases.set(f.properties.id, f.properties.id);
            aliases.set(f.properties.iso_a3, f.properties.id);
        });
        function add(code, index) {
            code = String(code || '').trim().toUpperCase();
            const id = aliases.get(code) || code;
            if (!id || !clusters[index]) return;
            if (!countries.has(id)) countries.set(id, new Set());
            countries.get(id).add(index);
        }
        clusters.forEach((c, i) => c.pays.forEach(code => add(code, i)));
        // The presentation helpers remove shared countries from each cluster.
        // Their membership indexes are 1-based and preserve cluster order.
        Object.entries(sharedCountries).forEach(([code, indexes]) => {
            indexes.forEach(i => add(code, i - 1));
        });
        const names = new Intl.DisplayNames([locale], {type: 'region'});
        const points = [];
        countries.forEach((indexes, id) => {
            if (!geoIds.has(id) && !anchors[id]) return;
            const memberships = Array.from(indexes).sort((a, b) => a - b);
            const point = {
                id, name: id.length === 2 ? names.of(id) : id,
                titles: memberships.map(i => clusters[i].title),
                colors: memberships.map(i => clusters[i].color)
            };
            if (anchors[id]) [point.lat, point.long] = anchors[id];
            points.push(point);
        });
        function markers(data, type, stroke) {
            if (!data.length) return;
            const series = map.marker(data);
            series.geoIdField('id');
            series.type(type);
            series.size(markerRadius());
            series.stroke('#ffffff', stroke);
            series.labels(false);
            series.zIndex(50);
            series.hovered().size(markerRadius()).stroke('#203541', 1);
            markerSeries.push(series);
            series.tooltip().titleFormat('{%name}');
            series.tooltip().format(function () {
                return this.getData('titles').join('\n');
            });
        }
        [points.filter(p => p.lat === undefined), points.filter(p => p.lat !== undefined)].forEach(group => {
            markers(group.filter(p => p.colors.length === 1).map(p => ({...p, fill: p.colors[0]})), 'circle', 1.8);
            const max = Math.max(0, ...group.map(p => p.colors.length));
            for (let count = 2; count <= max; count++) {
                for (let index = 0; index < count; index++) {
                    markers(group.filter(p => p.colors.length === count).map(p => ({...p, fill: p.colors[index]})), sector(index, count), .7);
                }
            }
        });
        // Keep circles and all their colored sectors aligned after rotation.
        mobile.addEventListener('change', function () {
            map.suspendSignalsDispatching();
            try {
                markerSeries.forEach(series => {
                    series.size(markerRadius());
                    series.hovered().size(markerRadius());
                });
            } finally {
                map.resumeSignalsDispatching(true);
            }
        });
    };

    global.addCountryMentionDiscs = function (map, seriesData, locale) {
        // Use the same mobile breakpoint as the country maps' legend layout.
        const mobile = global.matchMedia('(max-width: 640px)');
        const markerSeries = [];
        const markerRadius = diameter => diameter * (mobile.matches ? .25 : .5);
        const geoIds = new Set(global.anychart.maps.world.features.map(f => f.properties.id));
        const names = new Intl.DisplayNames([locale], {type: 'region'});
        const points = new Map();
        seriesData.forEach(bucket => bucket.data.forEach(row => {
            const id = String(row.id || '').trim().toUpperCase();
            const count = Number(row.count === undefined ? row.name : row.count);
            // Organizations/regions such as EU, UN and WB have no country anchor.
            if (!Number.isFinite(count) || count <= 0 || (!geoIds.has(id) && !anchors[id])) return;
            const point = {id, name: names.of(id), count, color: bucket.color};
            if (anchors[id]) [point.lat, point.long] = anchors[id];
            points.set(id, point);
        }));
        if (!points.size) return;
        const values = Array.from(points.values()).sort((a, b) => b.count - a.count);
        const minimum = values[values.length - 1].count;
        const maximum = values[0].count;
        const groups = new Map();
        values.forEach(point => {
            // Scale the colored diameter, not the area. Keep 12/50px endpoints;
            // ties (including a single-value dataset) always have equal sizes.
            point.diameter = maximum === minimum ? 50 :
                12 + 38 * Math.sqrt((point.count - minimum) / (maximum - minimum));
            // Share a series only when radius, color and anchor type agree.
            const key = JSON.stringify([point.count, point.color, point.lat === undefined]);
            if (!groups.has(key)) groups.set(key, []);
            groups.get(key).push(point);
        });
        let order = 0;
        groups.forEach(data => {
            const point = data[0];
            const series = map.marker(data);
            series.geoIdField('id');
            series.type('circle');
            series.size(markerRadius(point.diameter));
            series.fill(point.color);
            series.stroke('#ffffff', 1.5);
            series.labels(false);
            // Draw smaller discs last, so nearby small countries remain reachable.
            series.zIndex(50 + order++);
            series.legendItem().enabled(false);
            series.hovered().size(markerRadius(point.diameter)).fill(point.color).stroke('#ffffff', 1.5);
            markerSeries.push({series, diameter: point.diameter});
            series.tooltip().titleFormat('{%name}');
            series.tooltip().format(function () {
                const count = this.getData('count');
                return count.toLocaleString(locale) + (count === 1 ? ' mention' : ' mentions');
            });
        });
        // Also adapt existing markers after rotation or a viewport resize.
        mobile.addEventListener('change', function () {
            map.suspendSignalsDispatching();
            try {
                markerSeries.forEach(({series, diameter}) => {
                    series.size(markerRadius(diameter));
                    series.hovered().size(markerRadius(diameter));
                });
            } finally {
                map.resumeSignalsDispatching(true);
            }
        });
    };
})(window);
