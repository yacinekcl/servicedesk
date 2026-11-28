import Chart from 'chart.js/auto';

const canvas = document.getElementById('status-chart');
const dataElement = document.getElementById('dashboard-data');

if (canvas && dataElement) {
    const { pie } = JSON.parse(dataElement.textContent);

    new Chart(canvas, {
        type: 'pie',
        data: {
            labels: ['En cours de traitement', 'Clôturé'],
            datasets: [{
                data: [pie.inProgress, pie.closed],
                backgroundColor: ['#0ea5e9', '#22c55e'],
                borderColor: '#ffffff',
                borderWidth: 2,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: (ctx) => {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total ? Math.round((ctx.parsed / total) * 100) : 0;
                            return ` ${ctx.label} : ${ctx.parsed} (${pct} %)`;
                        },
                    },
                },
            },
        },
    });
}