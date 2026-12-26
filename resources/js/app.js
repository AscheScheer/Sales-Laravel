import {
    createIcons, LayoutDashboard, ShoppingBag, Tags, ChartNoAxesCombined, ChevronDown,
    LogOut, CircleCheck, Pencil, Trash2, Search, ListFilter, Plus, Download, CalendarDays,
    Wallet, Package, ReceiptText, TrendingDown, TrendingUp, ArrowUpRight, ArrowRight,
    Mail, LockKeyhole, Eye, EyeOff, MousePointerClick,
} from 'lucide';

const icons = {
    LayoutDashboard, ShoppingBag, Tags, ChartNoAxesCombined, ChevronDown,
    LogOut, CircleCheck, Pencil, Trash2, Search, ListFilter, Plus, Download, CalendarDays,
    Wallet, Package, ReceiptText, TrendingDown, TrendingUp, ArrowUpRight, ArrowRight,
    Mail, LockKeyhole, Eye, EyeOff, MousePointerClick,
};
createIcons({ icons });

document.querySelector('#show-password')?.addEventListener('click', event => {
    const field = document.querySelector('#password');
    const show = field.type === 'password';
    field.type = show ? 'text' : 'password';
    const button = event.currentTarget;
    button.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    button.querySelector('svg').setAttribute('data-lucide', show ? 'eye-off' : 'eye');
    createIcons({ icons, root: button });
});

document.querySelector('#demo')?.addEventListener('click', event => {
    const {email, password} = event.currentTarget.dataset;
    document.querySelector('[name=email]').value = email;
    document.querySelector('#password').value = password;
    document.querySelector('.login .primary').focus();
});

const account = document.querySelector('.account');
document.addEventListener('click', event => {
    if (account && !account.contains(event.target)) account.open = false;
});
document.addEventListener('keydown', event => {
    if (account && event.key === 'Escape') account.open = false;
});

const dialog = document.querySelector('#confirm-delete');
document.querySelectorAll('[data-delete]').forEach(form => {
    form.addEventListener('submit', event => {
        event.preventDefault();
        dialog.querySelector('p').textContent = 'Delete ' + form.dataset.delete + '? This cannot be undone.';
        dialog.returnValue = '';
        dialog.addEventListener('close', () => {
            if (dialog.returnValue === 'delete') form.submit();
        }, {once: true});
        dialog.showModal();
    });
});

const dollars = new Intl.NumberFormat('en-US', {style: 'currency', currency: 'USD'});
const output = document.querySelector('#total');
if (output) {
    const update = () => {
        const fields = output.form.elements;
        const cents = Math.round(fields.unit_price.value * 100);
        output.value = dollars.format(cents * fields.quantity.value / 100);
    };
    output.form.addEventListener('input', update);
    update();
}

const canvas = document.querySelector('[data-chart]');
if (canvas) {
    const {default: Chart} = await import('chart.js/auto');
    await document.fonts.ready;
    const data = JSON.parse(canvas.dataset.chart);
    const compact = new Intl.NumberFormat('en-US', {notation:'compact', maximumFractionDigits: 1});
    const blue = '#345eff';
    const current = {
        label: data.name || 'Current period', data: data.values,
        borderColor: blue, borderWidth: data.type === 'line' ? 2.7 : 0,
        borderRadius: 5, maxBarThickness: 60, fill: data.type === 'line',
        backgroundColor: ({chart}) => {
            if (data.type === 'bar' || !chart.chartArea) return blue;
            const gradient = chart.ctx.createLinearGradient(0, chart.chartArea.top, 0, chart.chartArea.bottom);
            gradient.addColorStop(0,'rgba(52,94,255,.24)');
            gradient.addColorStop(1,'rgba(52,94,255,.012)');
            return gradient;
        },
    };
    const datasets = [current];
    if (data.previous) datasets.push({
        label: 'Previous period', data: data.previous, borderColor: '#b3c0d6',
        backgroundColor: '#b3c0d6', borderDash: [5,5], borderWidth: 2,
    });
    Chart.defaults.font.family = '"Inter Variable", sans-serif';
    Chart.defaults.color = '#798398';
    new Chart(canvas, {
        type: data.type,
        data: {labels: data.labels, datasets},
        options: {
            responsive: true, maintainAspectRatio: false, animation: false,
            interaction: {intersect: false, mode:'index'},
            elements: {
                line: {cubicInterpolationMode:'monotone'},
                point: {radius:data.values.length === 1 ? 4 : 0, hoverRadius:5, hoverBackgroundColor:blue, hoverBorderColor:'#fff', hoverBorderWidth:2},
            },
            plugins: {
                legend:{display:false},
                tooltip: {
                    padding:12, boxPadding:5,
                    callbacks: {label: ctx => ctx.dataset.label + '  ' + (data.money ? dollars.format(ctx.raw/100) : ctx.formattedValue)},
                },
            },
            scales: {
                x:{grid:{display:false}, border:{display:false}, ticks:{maxRotation:0, maxTicksLimit:canvas.parentElement.clientWidth<480 ? 4 : 7, padding:8, font:{size:11}}},
                y:{
                    beginAtZero:true, border:{display:false, dash:[4,4]},
                    grid:{color:'#e6eaf1',drawTicks:false},
                    ticks:{maxTicksLimit:6, padding:9, precision:0, font:{size:11},
                        callback: n => data.money ? '$' + (n < 100 ? (n/100).toFixed(2) : compact.format(n/100)) : compact.format(n)},
                },
            },
        },
    });

    document.querySelector('#download')?.addEventListener('click', () => {
        const image = document.createElement('canvas');
        const scale = 2;
        const width = Math.max(640,canvas.clientWidth+64);
        image.width = scale * width;
        image.height = scale * (canvas.clientHeight+150);
        const ctx = image.getContext('2d');
        ctx.scale(scale, scale);
        ctx.fillStyle = 'white';
        ctx.fillRect(0,0,image.width,image.height);
        ctx.fillStyle = '#17213a';
        ctx.font = 'bold 22px "Inter Variable"';
        ctx.fillText(document.querySelector('#graph-title').textContent,32,43,width-64);
        ctx.font = '15px "Inter Variable"';
        ctx.fillText(document.querySelector('#period').textContent,32,72);
        ctx.fillText('Total   ' + document.querySelector('#graph-total').textContent,32,98);
        ctx.drawImage(canvas,32,118,width-64,canvas.clientHeight);
        const link = document.createElement('a');
        link.href = image.toDataURL('image/png');
        link.download = 'strata-sales.png';
        link.click();
    });
}
