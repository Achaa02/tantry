<!-- resources/js/Components/Admin/SalesChart.vue -->
<template>
    <div class="h-64">
        <canvas ref="chartCanvas"></canvas>
    </div>
</template>

<script setup>
import { ref, onMounted, watch, onUnmounted } from 'vue';
import { Chart, registerables } from 'chart.js';

Chart.register(...registerables);

const props = defineProps({
    data: {
        type: Array,
        required: true,
    },
    type: {
        type: String,
        default: 'line',
        validator: (value) => ['line', 'bar'].includes(value),
    },
});

const chartCanvas = ref(null);
let chartInstance = null;

const createChart = () => {
    if (!chartCanvas.value || !props.data || props.data.length === 0) return;

    const labels = props.data.map(item => item.label || item.date);
    const revenueData = props.data.map(item => item.revenue || 0);
    const ordersData = props.data.map(item => item.orders || 0);

    if (chartInstance) {
        chartInstance.destroy();
    }

    const isLine = props.type === 'line';

    chartInstance = new Chart(chartCanvas.value, {
        type: props.type,
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pendapatan',
                    data: revenueData,
                    borderColor: '#4F46E5',
                    backgroundColor: isLine ? 'rgba(79, 70, 229, 0.1)' : '#4F46E5',
                    tension: 0.4,
                    fill: isLine,
                    yAxisID: 'y',
                    borderRadius: 4,
                    borderWidth: 2,
                },
                {
                    label: 'Pesanan',
                    data: ordersData,
                    borderColor: '#10B981',
                    backgroundColor: isLine ? 'rgba(16, 185, 129, 0.1)' : '#10B981',
                    tension: 0.4,
                    fill: isLine,
                    yAxisID: 'y1',
                    borderRadius: 4,
                    borderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false,
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        padding: 20,
                    },
                },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.9)',
                    titleColor: '#1F2937',
                    bodyColor: '#4B5563',
                    borderColor: '#E5E7EB',
                    borderWidth: 1,
                    cornerRadius: 8,
                    boxShadow: '0 4px 6px -1px rgba(0, 0, 0, 0.1)',
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (context.dataset.label === 'Pendapatan') {
                                label += ': Rp ' + new Intl.NumberFormat('id-ID').format(context.parsed.y);
                            } else {
                                label += ': ' + context.parsed.y + ' order';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: {
                        drawBorder: false,
                    },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) {
                                return 'Rp ' + (value / 1000000).toFixed(1) + 'M';
                            }
                            if (value >= 1000) {
                                return 'Rp ' + (value / 1000).toFixed(0) + 'K';
                            }
                            return 'Rp ' + value;
                        }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: {
                        drawOnChartArea: false,
                        drawBorder: false,
                    },
                    ticks: {
                        stepSize: 1,
                    }
                },
                x: {
                    grid: {
                        drawBorder: false,
                    },
                },
            },
        },
    });
};

onMounted(() => {
    createChart();
});

watch(() => props.data, () => {
    createChart();
}, { deep: true });

watch(() => props.type, () => {
    createChart();
});

onUnmounted(() => {
    if (chartInstance) {
        chartInstance.destroy();
    }
});
</script>