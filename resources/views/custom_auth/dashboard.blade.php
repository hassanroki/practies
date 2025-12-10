<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Work Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {

            /* সব Edit/Delete button লুকাবে */
            .btn,
            button,
            a[href*="edit"],
            a[href*="delete"] {
                display: none !important;
            }

            /* Action column hide */
            th:last-child,
            td:last-child {
                display: none !important;
            }

            /* যদি 2টি action column থাকে */
            table th:nth-last-child(1),
            table th:nth-last-child(2),
            table td:nth-last-child(1),
            table td:nth-last-child(2) {
                display: none !important;
            }

            /* Avoid table breaking */
            table {
                page-break-inside: avoid;
            }
        }
    </style>

</head>

<body>
    <div class="container mt-5">

        <!-- Project Work Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="{{ route('project_works.create') }}" class="btn btn-info">Add Project Work</a>
            <a href="{{ route('project_costs.create') }}" class="btn btn-info">Add Project Cost</a>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

            <!-- Title -->
            <h1 class="mb-0">Project Reports</h1>

            <!-- Filter Form -->
            <form method="GET" action="{{ route('custom_auth.dashboard') }}" class="d-flex gap-2">
                <select name="project_id" class="form-select">
                    <option value="">-- All Projects --</option>
                    @foreach ($projects as $p)
                        <option value="{{ $p->id }}"
                            {{ isset($filterProjectId) && $filterProjectId == $p->id ? 'selected' : '' }}>
                            {{ $p->name }}
                        </option>
                    @endforeach
                </select>

                <button class="btn btn-success" type="submit">Filter</button>
            </form>

            <!-- Print Button -->
            <button class="btn btn-primary" onclick="printReport()">Print Report</button>

        </div>




        <div id="report-section">
            @foreach ($report as $r)
                <h3 class="mt-5">Project Name: {{ $r['project']->name }}</h3>

                <!-- Project Works Table -->
                <table class="table table-bordered table-striped mb-4">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Description</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Date</th>
                            <th>Retention</th>
                            <th>Other Deduction</th>
                            <th>Payment</th>
                            <th>Due Balance</th>
                            <th>Remark</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($r['works'] as $index => $work)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $work->description }}</td>
                                <td>{{ $work->qty }}</td>
                                <td>{{ $work->unit }}</td>
                                <td>{{ $work->unit_price }}</td>
                                <td>{{ $work->t_price }}</td>
                                <td>{{ date('d/m/Y', strtotime($work->work_date)) }}</td>
                                <td>{{ $work->retion }}</td>
                                <td>{{ $work->other_deduction }}</td>
                                <td>
                                    <ul>
                                        @php $workTotalPayment = 0; @endphp
                                        @if (isset($r['payments'][$work->id]))
                                            @foreach ($r['payments'][$work->id] as $payment)
                                                <li>{{ $payment->amount }}</li>
                                                @php $workTotalPayment += $payment->amount; @endphp
                                            @endforeach
                                        @else
                                            <li>0</li>
                                        @endif
                                    </ul>
                                    <strong>Total: {{ $workTotalPayment }}</strong>
                                </td>
                                <td>{{ $work->due_balance }}</td>
                                <td>{{ $work->remark }}</td>
                                <td>
                                    <a href="{{ route('project_works.edit', $work->id) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <form action="{{ route('project_works.destroy', $work->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure?')">Delete</button>
                                    </form>
                                </td>

                            </tr>
                        @endforeach
                        <tr class="table-light">
                            <td colspan="5"><strong>Total</strong></td>
                            <td>{{ $r['total_work'] }}</td>
                            <td></td>
                            <td>{{ $r['totalRetion'] }}</td>
                            <td>{{ $r['totalOtherDeduction'] }}</td>
                            <td>{{ $r['totalPayment'] }}</td>
                            <td>{{ $r['totalDueBallance'] }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <!-- Project Costs Table -->
                <table class="table table-bordered table-striped mb-4">
                    <thead class="table-secondary">
                        <tr>
                            <th>#</th>
                            <th>Description</th>
                            <th>Qty</th>
                            <th>Unit</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Remark</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($r['costs'] as $index => $cost)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $cost->description }}</td>
                                <td>{{ $cost->qty }}</td>
                                <td>{{ $cost->unit }}</td>
                                <td>{{ $cost->unit_price }}</td>
                                <td>{{ $cost->t_price }}</td>
                                <td>{{ $cost->remark }}</td>
                                <td>
                                    <a href="{{ route('project_costs.edit', $cost->id) }}"
                                        class="btn btn-sm btn-primary">
                                        Edit
                                    </a>
                                    <form action="{{ route('project_costs.destroy', $cost->id) }}" method="POST"
                                        style="display:inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this cost?')">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        <tr class="table-light">
                            <td colspan="5"><strong>Total Cost</strong></td>
                            <td>{{ $r['total_cost'] }}</td>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <h5>Total Profit / Loss: <strong>{{ $r['profit_or_loss'] }}</strong></h5>
                <hr>
            @endforeach
        </div>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function printReport() {
            var printContents = document.getElementById('report-section').innerHTML;
            var originalContents = document.body.innerHTML;

            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload();
        }
    </script>
</body>

</html>
