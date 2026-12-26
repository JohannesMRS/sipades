import { ArcElement, BarController, BarElement, CategoryScale, Chart, DoughnutController, LinearScale, Tooltip } from 'chart.js';

Chart.register(ArcElement, BarController, BarElement, CategoryScale, DoughnutController, LinearScale, Tooltip);

/** Reads a CSS custom property from :root so charts follow the design tokens. */
const token = (name) => getComputedStyle(document.documentElement).getPropertyValue(name).trim();

export const rupiah = (amount) => 'Rp\u00A0' + Math.round(amount).toLocaleString('id-ID');

export const compactRupiah = (amount) => amount >= 1e9
    ? (amount / 1e9).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' miliar'
    : Math.round(amount / 1e6).toLocaleString('id-ID') + ' juta';

const reducedMotion = () => matchMedia('(prefers-reduced-motion: reduce)').matches;

Chart.defaults.font.family = token('--font-body');
Chart.defaults.font.size = 14;
Chart.defaults.color = token('--muted');
Chart.defaults.animation = reducedMotion() ? false : { duration: 500 };

const tooltip = (label) => ({
    backgroundColor: token('--primary-deep'),
    padding: 10,
    cornerRadius: 6,
    titleFont: { weight: 600 },
    callbacks: { label },
});

/** Splits a long axis label into lines of at most `width` characters. */
const wrapLabel = (label, width = 22) => label.split(' ').reduce((lines, word) => {
    const last = lines[lines.length - 1];
    if (last && `${last} ${word}`.length <= width) {
        lines[lines.length - 1] = `${last} ${word}`;
    } else {
        lines.push(word);
    }

    return lines;
}, []);

/**
 * Draws (or redraws) a budget-versus-realization bar chart on a canvas.
 *
 * @param {HTMLCanvasElement} canvas
 * @param {{labels: string[], budget: number[], realized: number[], horizontal?: boolean}} data
 */
export function budgetBarChart(canvas, { labels, budget, realized, horizontal = false }) {
    Chart.getChart(canvas)?.destroy();

    const valueAxis = horizontal ? 'x' : 'y';
    const categoryAxis = horizontal ? 'y' : 'x';
    const bar = { borderRadius: 4, borderSkipped: 'start', maxBarThickness: 28 };
    const narrow = canvas.clientWidth < 480;

    return new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Anggaran', data: budget, backgroundColor: token('--chart-budget'), ...bar },
                { label: 'Realisasi', data: realized, backgroundColor: token('--chart-realized'), ...bar },
            ],
        },
        options: {
            indexAxis: categoryAxis,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: { tooltip: tooltip((item) => ` ${item.dataset.label}: ${rupiah(item.raw)}`) },
            scales: {
                [valueAxis]: {
                    beginAtZero: true,
                    grid: { color: token('--line') },
                    border: { display: false },
                    ticks: { maxRotation: 0, maxTicksLimit: narrow ? 4 : 9, callback: (value) => compactRupiah(value) },
                },
                [categoryAxis]: {
                    grid: { display: false },
                    border: { color: token('--line') },
                    ticks: {
                        autoSkip: false,
                        maxRotation: 0,
                        color: token('--ink'),
                        callback(value) {
                            const label = this.getLabelForValue(value);

                            // Labels wrap instead of tilting, shorter lines on narrow screens
                            return wrapLabel(label, horizontal ? (narrow ? 14 : 22) : (narrow ? 10 : 16));
                        },
                    },
                },
            },
        },
    });
}

/**
 * Draws (or redraws) a doughnut of shares, coloured with the fixed categorical series order.
 *
 * @param {HTMLCanvasElement} canvas
 * @param {{labels: string[], values: number[]}} data
 */
export function shareDoughnutChart(canvas, { labels, values }) {
    Chart.getChart(canvas)?.destroy();

    const total = values.reduce((sum, value) => sum + value, 0);

    return new Chart(canvas, {
        type: 'doughnut',
        data: {
            labels,
            datasets: [{
                data: values,
                backgroundColor: values.map((_, index) => token(`--chart-series-${index + 1}`)),
                borderColor: token('--surface'),
                borderWidth: 2,
                hoverOffset: 4,
            }],
        },
        options: {
            cutout: '68%',
            plugins: {
                tooltip: tooltip((item) => ` ${rupiah(item.raw)} (${total ? Math.round(item.raw / total * 100) : 0}%)`),
            },
        },
    });
}

/** Colour of a categorical series slot, for building legends next to a chart. */
export const seriesColor = (index) => token(`--chart-series-${index + 1}`);
