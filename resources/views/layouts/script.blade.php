<script>
        // Check authentication
        if (!localStorage.getItem('cofitevAuth')) {
            window.location.href = 'login';
        }

        // Update last updated time
        document.getElementById('lastUpdated').textContent = new Date().toLocaleString('id-ID');

        // Mock data
        const weeklySales = [
            { label: 'Sen', amount: 1800000 },
            { label: 'Sel', amount: 2100000 },
            { label: 'Rab', amount: 1950000 },
            { label: 'Kam', amount: 2300000 },
            { label: 'Jum', amount: 2450000 },
            { label: 'Sab', amount: 2800000 },
            { label: 'Min', amount: 2200000 }
        ];

        const monthlySales = [
            { label: 'Jan', amount: 45000000 },
            { label: 'Feb', amount: 52000000 },
            { label: 'Mar', amount: 48000000 },
            { label: 'Apr', amount: 61000000 },
            { label: 'Mei', amount: 58000000 },
            { label: 'Jun', amount: 67000000 }
        ];

        let currentPeriod = 'weekly';

        // Render chart
        function renderChart(data) {
            const maxAmount = Math.max(...data.map(d => d.amount));
            const chartContainer = document.getElementById('salesChart');
            chartContainer.innerHTML = '';

            data.forEach(item => {
                const heightPercent = (item.amount / maxAmount) * 100;
                const barWrapper = document.createElement('div');
                barWrapper.className = 'chart-bar';

                const tooltip = document.createElement('div');
                tooltip.className = 'chart-tooltip';
                tooltip.textContent = new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    notation: 'compact'
                }).format(item.amount);

                const barFill = document.createElement('div');
                barFill.className = 'chart-bar-fill';
                barFill.style.height = heightPercent + '%';

                const label = document.createElement('div');
                label.className = 'chart-bar-label';
                label.textContent = item.label;

                barWrapper.appendChild(tooltip);
                barWrapper.appendChild(barFill);
                barWrapper.appendChild(label);
                chartContainer.appendChild(barWrapper);
            });
        }

        // Change chart period
        function changeChartPeriod(period) {
            currentPeriod = period;
            const data = period === 'weekly' ? weeklySales : monthlySales;
            renderChart(data);

            // Update button styles
            document.getElementById('btnWeekly').className = period === 'weekly' ? 'btn btn-primary btn-sm' : 'btn btn-sm';
            document.getElementById('btnMonthly').className = period === 'monthly' ? 'btn btn-primary btn-sm' : 'btn btn-sm';
        }

        // Logout function
        function logout() {
            localStorage.removeItem('cofitevAuth');
            window.location.href = 'login';
        }

        // Initialize chart
        renderChart(weeklySales);
    </script>