@extends('admin.layouts.app')

@section('content')
<div class="container-fluid py-2">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div><h1 class="h2 fw-bold mb-1">Farm Financial Overview</h1><p class="text-muted mb-0">Sales, operating expenses and cash flow from recorded business activity.</p></div>
        <a class="btn btn-danger" href="{{ route('admin.expenses.index') }}">+ Record Expense</a>
    </div>

    <form method="GET" action="{{ route('admin.sales.index') }}" class="card card-body mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-12 col-md-5"><label for="period" class="form-label fw-semibold">Reporting period</label><select class="form-select" name="filter" id="period"><option value="all" @selected($filter === 'all')>All time</option><option value="week" @selected($filter === 'week')>This week</option><option value="month" @selected($filter === 'month')>This month</option><option value="year" @selected($filter === 'year')>This year</option></select></div>
            <div class="col-12 col-md-5"><label for="category" class="form-label fw-semibold">Product category</label><select class="form-select" name="category" id="category"><option value="all" @selected($category === 'all')>All products</option>@foreach($categories as $key => $label)<option value="{{ $key }}" @selected($category === $key)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-12 col-md-2 d-grid"><button class="btn btn-success">Apply filters</button></div>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="small text-uppercase text-muted fw-bold">Sales revenue</div><div class="fs-3 fw-bold text-success">KES {{ number_format($totalRevenue, 2) }}</div><div class="small text-muted">Paid orders in selected period</div></div></div></div>
        <div class="col-12 col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="small text-uppercase text-muted fw-bold">Recorded expenses</div><div class="fs-3 fw-bold text-danger">KES {{ number_format($totalExpenses, 2) }}</div><div class="small text-muted">Expenses in selected period</div></div></div></div>
        <div class="col-12 col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="small text-uppercase text-muted fw-bold">Operating balance</div><div class="fs-3 fw-bold {{ $netProfit >= 0 ? 'text-primary' : 'text-danger' }}">KES {{ number_format($netProfit, 2) }}</div><div class="small text-muted">Revenue minus recorded expenses</div></div></div></div>
        <div class="col-12 col-sm-6 col-xl-3"><div class="card h-100"><div class="card-body"><div class="small text-uppercase text-muted fw-bold">{{ $category === 'all' ? 'All business balance' : $categories[$category] . ' net contribution' }}</div><div class="fs-3 fw-bold {{ $selectedBalance >= 0 ? 'text-info' : 'text-danger' }}">KES {{ number_format($selectedBalance, 2) }}</div><div class="small text-muted">Revenue less {{ $category === 'all' ? 'all' : 'direct' }} expenses{{ $category === 'all' ? '' : ' (shared overhead excluded)' }}</div></div></div></div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-12 col-xl-6"><div class="card h-100"><div class="card-body"><h2 class="h5 fw-bold">Revenue by product category</h2><p class="small text-muted">Chicken includes chicks and mature birds.</p><div style="height:310px"><canvas id="categoryChart" aria-label="Pie chart showing sales revenue by product category"></canvas></div></div></div></div>
        <div class="col-12 col-xl-6"><div class="card h-100"><div class="card-body"><h2 class="h5 fw-bold">Expenses by business area</h2><p class="small text-muted">Assign costs to a product line or shared overhead in the expense ledger.</p><div style="height:310px"><canvas id="expenseChart" aria-label="Pie chart showing expenses by business area"></canvas></div></div></div></div>
        <div class="col-12"><div class="card h-100"><div class="card-body"><h2 class="h5 fw-bold">Monthly cash flow</h2><p class="small text-muted">Sales compared with recorded expenses over the last six months.</p><div style="height:310px"><canvas id="cashflowChart" aria-label="Bar chart showing monthly revenue and expenses"></canvas></div></div></div></div>
    </div>

    <div class="card mb-4"><div class="card-header bg-transparent"><h2 class="h5 fw-bold mb-0">Sales transactions</h2></div><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>Order</th><th>Date</th><th>Customer</th><th>Phone</th><th>Product</th><th>Category</th><th>Qty</th><th class="text-end">Revenue</th></tr></thead><tbody>
        @forelse($salesRows as $row)<tr><td><a href="{{ route('admin.orders.show', $row['order']) }}">#{{ $row['order']->id }}</a></td><td>{{ $row['paid_at']->format('d M Y') }}</td><td>{{ $row['order']->customer_name }}</td><td>{{ $row['order']->phone }}</td><td>{{ Str::title(str_replace('_', ' ', $row['name'])) }}</td><td>{{ $row['category_label'] }}</td><td>{{ $row['quantity'] }}</td><td class="text-end fw-semibold text-success">KES {{ number_format($row['amount'], 2) }}</td></tr>
        @empty<tr><td colspan="8" class="text-center text-muted py-5">No paid sales match the selected filters.</td></tr>@endforelse
    </tbody></table></div></div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2"><p class="small text-muted mb-0">Operating balance is an estimate based on sales and expense entries recorded in AMIC Farm.</p><a href="{{ route('admin.expenses.index') }}">Review expense ledger</a></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = @json(array_values($categories));
    const values = @json(array_values($categoryRevenue));
    const expenseAreaLabels = ['Chicken', 'Eggs', 'Feeds', 'Vaccines', 'Shared overhead'];
    const expenseAreaValues = @json(array_values($businessAreaExpenses));
    const cashflowLabels = @json($cashflowLabels);
    const revenue = @json($cashflowRevenue);
    const expenses = @json($cashflowExpenses);
    const palette = ['#198754', '#e4a11b', '#3478c7', '#a653bd'];
    const chartOptions = () => ({
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { color: document.documentElement.dataset.bsTheme === 'dark' ? '#e7ece8' : '#495057' } } }
    });
    const categoryChart = new Chart(document.getElementById('categoryChart'), {
        type: 'pie', data: { labels, datasets: [{ data: values, backgroundColor: palette, borderWidth: 2, borderColor: document.documentElement.dataset.bsTheme === 'dark' ? '#202822' : '#fff' }] }, options: chartOptions()
    });
    const expenseChart = new Chart(document.getElementById('expenseChart'), {
        type: 'pie', data: { labels: expenseAreaLabels, datasets: [{ data: expenseAreaValues, backgroundColor: [...palette, '#68776d'], borderWidth: 2, borderColor: document.documentElement.dataset.bsTheme === 'dark' ? '#202822' : '#fff' }] }, options: chartOptions()
    });
    const cashflowChart = new Chart(document.getElementById('cashflowChart'), {
        type: 'bar', data: { labels: cashflowLabels, datasets: [
            { label: 'Revenue (KES)', data: revenue, backgroundColor: '#198754' },
            { label: 'Expenses (KES)', data: expenses, backgroundColor: '#dc3545' }
        ] }, options: { ...chartOptions(), scales: { x: { ticks: { color: document.documentElement.dataset.bsTheme === 'dark' ? '#e7ece8' : '#495057' }, grid: { color: document.documentElement.dataset.bsTheme === 'dark' ? '#3b463f' : '#e9ecef' } }, y: { beginAtZero: true, ticks: { color: document.documentElement.dataset.bsTheme === 'dark' ? '#e7ece8' : '#495057' }, grid: { color: document.documentElement.dataset.bsTheme === 'dark' ? '#3b463f' : '#e9ecef' } } } }
    });
    document.addEventListener('amic-theme-change', function (event) {
        const dark = event.detail.theme === 'dark';
        const color = dark ? '#e7ece8' : '#495057';
        const grid = dark ? '#3b463f' : '#e9ecef';
        [categoryChart, expenseChart, cashflowChart].forEach(chart => {
            chart.options.plugins.legend.labels.color = color;
            if (chart.options.scales) {
                chart.options.scales.x.ticks.color = color;
                chart.options.scales.y.ticks.color = color;
                chart.options.scales.x.grid.color = grid;
                chart.options.scales.y.grid.color = grid;
            }
            chart.update();
        });
    });
});
</script>
@endsection
