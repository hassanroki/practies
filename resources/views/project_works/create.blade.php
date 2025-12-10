<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Work Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Add Project Work & Payment</h2>

    <form action="{{ route('project_works.store') }}" method="POST">
        @csrf

        <!-- Project Dropdown -->
        <div class="mb-3">
            <label for="project_id" class="form-label">Select Project</label>
            <select class="form-select" id="project_id" name="project_id" required>
                <option value="" selected disabled>-- Select Project --</option>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}">{{ $project->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Work Details -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="qty" class="form-label">Quantity</label>
                <input type="number" step="0.01" class="form-control" id="qty" name="qty" required>
            </div>
            <div class="col-md-4">
                <label for="unit" class="form-label">Unit</label>
                <input type="text" class="form-control" id="unit" name="unit" required>
            </div>
            <div class="col-md-4">
                <label for="unit_price" class="form-label">Unit Price</label>
                <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="t_price" class="form-label">Total Price</label>
            <input type="number" step="0.01" class="form-control" id="t_price" name="t_price" readonly>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label for="retion" class="form-label">Retention</label>
                <input type="number" step="0.01" class="form-control" id="retion" name="retion">
            </div>
            <div class="col-md-4">
                <label for="other_deduction" class="form-label">Other Deduction</label>
                <input type="number" step="0.01" class="form-control" id="other_deduction" name="other_deduction">
            </div>

        </div>
        <hr>
        <h4>Payments</h4>

        <!-- Dynamic Payments Container -->
        <div id="payment-container">
            <div class="payment-row row mb-3">
                <div class="col-md-10">
                    <label class="form-label">Payment 1st</label>
                    <input type="number" step="0.01" class="form-control" name="payment_amount[]">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-success btn-add">+</button>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label for="remark" class="form-label">Remark</label>
            <textarea class="form-control" id="remark" name="remark" rows="3"></textarea>
        </div>
 <div class="col-md-4">
                <label for="due_balance" class="form-label">Due Balance</label>
                <input type="number" step="0.01" class="form-control" id="due_balance" name="due_balance" readonly>
            </div>


        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<!-- JavaScript -->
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

    // Event Listeners
    qtyInput.addEventListener('input', calculateTotalPrice);
    unitPriceInput.addEventListener('input', calculateTotalPrice);
    retionInput.addEventListener('input', calculateDueBalance);
    otherDeductionInput.addEventListener('input', calculateDueBalance);

    container.addEventListener('click', function(e) {
        if(e.target.classList.contains('btn-add')) {
            const currentRow = e.target.closest('.payment-row');
            const newRow = currentRow.cloneNode(true);
            newRow.querySelector('input').value = '';

            const btn = newRow.querySelector('.btn-add');
            btn.classList.remove('btn-success', 'btn-add');
            btn.classList.add('btn-danger', 'btn-remove');
            btn.textContent = '-';

            container.appendChild(newRow);

            // Add listener to new input
            newRow.querySelector('input').addEventListener('input', calculateDueBalance);

            updateLabels();
        }

        if(e.target.classList.contains('btn-remove')) {
            const row = e.target.closest('.payment-row');
            row.remove();
            updateLabels();
            calculateDueBalance();
        }
    });

    // Initial setup
    updateLabels();
    calculateTotalPrice();

    // Add input listener for first payment
    container.querySelectorAll('input[name="payment_amount[]"]').forEach(input => {
        input.addEventListener('input', calculateDueBalance);
    });
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
