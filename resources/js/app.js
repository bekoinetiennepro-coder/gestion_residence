
import './bootstrap';

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;

Alpine.start();

function initAdminDashboardCharts() {
    const dataElement = document.getElementById('admin-dashboard-chart-data');

    // Ne rien faire si nous ne sommes pas sur le dashboard admin.
    if (!dataElement) return;

    const chartData = JSON.parse(dataElement.textContent);

    // Graphique : évolution des inscriptions
    const registrationsCanvas = document.getElementById('registrationsChart');

    if (registrationsCanvas) {
        new Chart(registrationsCanvas, {
            type: 'line',
            data: {
                labels: chartData.labels,
                datasets: [{
                    label: 'Établissements inscrits',
                    data: chartData.registrations,
                    borderColor: '#6366f1',
                    backgroundColor: 'rgba(99, 102, 241, 0.12)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4,
                    pointRadius: 3,
                    pointHoverRadius: 6,
                    pointBackgroundColor: '#6366f1',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                        displayColors: false,
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#64748b'
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#64748b'
                        },
                        grid: {
                            color: '#e2e8f0'
                        }
                    }
                }
            }
        });
    }

    // Graphique : répartition des établissements par statut
    const statusesCanvas = document.getElementById('statusesChart');

    if (statusesCanvas) {
        new Chart(statusesCanvas, {
            type: 'doughnut',
            data: {
                labels: chartData.statuses.labels,
                datasets: [{
                    data: chartData.statuses.values,
                    backgroundColor: [
                        '#10b981',
                        '#f59e0b',
                        '#f43f5e'
                    ],
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#111827',
                        padding: 12,
                    }
                }
            }
        });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAdminDashboardCharts);
} else {
    initAdminDashboardCharts();
}

