<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project Work & Payment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Edit Project Work & Payment</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('project_works.update', $work->id) }}" method="POST">
    @csrf
    @method('PUT')

        <!-- Project Dropdown -->
        <div class="mb-3">
            <label for="project_id" class="form-label">Select Project</label>
            <select class="form-select" id="project_id" name="project_id" required>
                <option value="" disabled>-- Select Project --</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" @if($project->id == $work->project_id) selected @endif>{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Work Details -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" value="{{ $work->description }}" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="qty" class="form-label">Quantity</label>
                <input type="number" step="0.01" class="form-control" id="qty" name="qty" value="{{ $work->qty }}" required>
            </div>
            <div class="col-md-4">
                <label for="unit" class="form-label">Unit</label>
                <input type="text" class="form-control" id="unit" name="unit" value="{{ $work->unit }}" required>
            </div>
            <div class="col-md-4">
                <label for="unit_price" class="form-label">Unit Price</label>
                <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" value="{{ $work->unit_price }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="t_price" class="form-label">Total Price</label>
            <input type="number" step="0.01" class="form-control" id="t_price" name="t_price" value="{{ $work->t_price }}" readonly>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="retion" class="form-label">Retention</label>
                <input type="number" step="0.01" class="form-control" id="retion" name="retion" value="{{ $work->retion }}">
            </div>
            <div class="col-md-4">
                <label for="other_deduction" class="form-label">Other Deduction</label>
                <input type="number" step="0.01" class="form-control" id="other_deduction" name="other_deduction" value="{{ $work->other_deduction }}">
            </div>
            <div class="col-md-4">
                <label for="due_balance" class="form-label">Due Balance</label>
                <input type="number" step="0.01" class="form-control" id="due_balance" name="due_balance" value="{{ $work->due_balance }}" readonly>
            </div>
        </div>

        <hr>
        <h4>Payments</h4>

        <div id="payment-container">
            @foreach($payments as $i => $payment)
            <div class="payment-row row mb-3">
                <div class="col-md-10">
                    <label class="form-label">Payment {{ $i+1 }}</label>
                    <input type="number" step="0.01" class="form-control" name="payment_amount[]" value="{{ $payment->amount }}">
                    <input type="hidden" name="payment_id[]" value="{{ $payment->id }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    @if($i == 0)
                        <button type="button" class="btn btn-success btn-add">+</button>
                    @else
                        <button type="button" class="btn btn-danger btn-remove">-</button>
                    @endif
                </div>
            </div>
            @endforeach

            @if(count($payments) == 0)
            <div class="payment-row row mb-3">
                <div class="col-md-10">
                    <label class="form-label">Payment 1st</label>
                    <input type="number" step="0.01" class="form-control" name="payment_amount[]">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-success btn-add">+</button>
                </div>
            </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="remark" class="form-label">Remark</label>
            <textarea class="form-control" id="remark" name="remark" rows="3">{{ $work->remark }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('payment-container');
    const qtyInput = document.getElementById('qty');
    const unitPriceInput = document.getElementById('unit_price');
    const tPriceInput = document.getElementById('t_price');
    const retionInput = document.getElementById('retion');
    const otherDeductionInput = document.getElementById('other_deduction');
    const dueBalanceInput = document.getElementById('due_balance');

    function getOrdinal(n) {
        if (n % 100 >= 11 && n % 100 <= 13) return n + 'th';
        switch (n % 10) {
            case 1: return n + 'st';
            case 2: return n + 'nd';
            case 3: return n + 'rd';
            default: return n + 'th';
        }
    }

    function updateLabels() {
        const rows = container.querySelectorAll('.payment-row');
        rows.forEach((row, index) => {
            const label = row.querySelector('label');
            const number = index + 1;
            label.textContent = `Payment ${getOrdinal(number)}`;
        });
    }

    function calculateTotalPrice() {
        const qty = parseFloat(qtyInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        tPriceInput.value = (qty * unitPrice).toFixed(2);
        calculateDueBalance();
    }

    function calculateDueBalance() {
        const tPrice = parseFloat(tPriceInput.value) || 0;
        const retion = parseFloat(retionInput.value) || 0;
        const otherDeduction = parseFloat(otherDeductionInput.value) || 0;

        let paymentTotal = 0;
        container.querySelectorAll('input[name="payment_amount[]"]').forEach(input => {
            paymentTotal += parseFloat(input.value) || 0;
        });

        const dueBalance = (tPrice + otherDeduction) - (retion + paymentTotal);
        dueBalanceInput.value = dueBalance.toFixed(2);
    }

    qtyInput.addEventListener('input', calculateTotalPrice);
    unitPriceInput.addEventListener('input', calculateTotalPrice);
    retionInput.addEventListener('input', calculateDueBalance);
    otherDeductionInput.addEventListener('input', calculateDueBalance);

    container.addEventListener('click', function(e) {
        if(e.target.classList.contains('btn-add')) {
            const currentRow = e.target.closest('.payment-row');
            const newRow = currentRow.cloneNode(true);
            newRow.querySelector('input[name="payment_amount[]"]').value = '';
            newRow.querySelector('input[name="payment_id[]"]')?.remove();

            const btn = newRow.querySelector('.btn-add');
            btn.classList.remove('btn-success', 'btn-add');
            btn.classList.add('btn-danger', 'btn-remove');
            btn.textContent = '-';

            container.appendChild(newRow);
            newRow.querySelector('input[name="payment_amount[]"]').addEventListener('input', calculateDueBalance);

            updateLabels();
        }

        if(e.target.classList.contains('btn-remove')) {
            const row = e.target.closest('.payment-row');
            row.remove();
            updateLabels();
            calculateDueBalance();
        }
    });

    updateLabels();
    calculateTotalPrice();

    container.querySelectorAll('input[name="payment_amount[]"]').forEach(input => {
        input.addEventListener('input', calculateDueBalance);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
