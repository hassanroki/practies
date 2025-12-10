<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Project Cost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Add Project Cost</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('project_costs.store') }}" method="POST">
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

        <!-- Description -->
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" class="form-control" id="description" name="description" required>
        </div>

        <!-- Qty, Unit, Unit Price -->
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

        <!-- Total Price -->
        <div class="mb-3">
            <label for="t_price" class="form-label">Total Price</label>
            <input type="number" step="0.01" class="form-control" id="t_price" name="t_price" readonly>
        </div>

        <!-- Remark -->
        <div class="mb-3">
            <label for="remark" class="form-label">Remark</label>
            <textarea class="form-control" id="remark" name="remark" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save</button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const qtyInput = document.getElementById('qty');
    const unitPriceInput = document.getElementById('unit_price');
    const tPriceInput = document.getElementById('t_price');

    function calculateTotal() {
        const qty = parseFloat(qtyInput.value) || 0;
        const unitPrice = parseFloat(unitPriceInput.value) || 0;
        tPriceInput.value = (qty * unitPrice).toFixed(2);
    }

    qtyInput.addEventListener('input', calculateTotal);
    unitPriceInput.addEventListener('input', calculateTotal);
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
