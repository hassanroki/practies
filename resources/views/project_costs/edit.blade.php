<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project Cost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

    <h2 class="mb-4">Edit Project Cost</h2>

    <form action="{{ route('project_costs.update', $cost->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Select Project</label>
            <select class="form-select" name="project_id" required>
                @foreach ($projects as $project)
                    <option value="{{ $project->id }}" {{ $project->id == $cost->project_id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description" value="{{ $cost->description }}" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Quantity</label>
                <input type="number" step="0.01" class="form-control" id="qty" name="qty"
                       value="{{ $cost->qty }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Unit</label>
                <input type="text" class="form-control" name="unit" value="{{ $cost->unit }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Unit Price</label>
                <input type="number" step="0.01" class="form-control" id="unit_price" name="unit_price"
                       value="{{ $cost->unit_price }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Total Price</label>
            <input type="number" step="0.01" class="form-control" id="t_price" name="t_price"
                   value="{{ $cost->t_price }}" readonly>
        </div>

        <div class="mb-3">
            <label class="form-label">Remark</label>
            <textarea class="form-control" name="remark" rows="3">{{ $cost->remark }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>


    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const qty = document.getElementById('qty');
    const unitPrice = document.getElementById('unit_price');
    const total = document.getElementById('t_price');

    function calc() {
        const q = parseFloat(qty.value) || 0;
        const u = parseFloat(unitPrice.value) || 0;
        total.value = (q * u).toFixed(2);
    }

    qty.addEventListener('input', calc);
    unitPrice.addEventListener('input', calc);
});
</script>

</body>
</html>
