@extends('layouts.admin')

@section('title', 'Shipment Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Shipments</h3>
                    <div class="card-tools">
                        <a href="{{ route('admin.shipments.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Shipment
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Order Number</th>
                                    <th>Customer</th>
                                    <th>Name</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($shipments as $shipment)
                                <tr>
                                    <td>{{ $shipment->id }}</td>
                                    <td><strong>{{ $shipment->order_number }}</strong></td>
                                    <td>
                                        {{ optional($shipment->user)->name ?? 'N/A' }}<br>
                                        <small>{{ optional($shipment->user)->email }}</small>
                                    </td>
                                    <td>{{ $shipment->name }}</td>
                                    <td>${{ number_format($shipment->amount, 2) }}</td>
                                    <td>
                                        <span class="badge badge-info">
                                            {{ ucfirst($shipment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ $shipment->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('admin.shipments.show', $shipment->id) }}" class="btn btn-sm btn-info">
                                                <i class="fas fa-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.shipments.edit', $shipment->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <button type="button"
                                                    class="btn btn-sm btn-danger"
                                                    onclick="deleteShipment({{ $shipment->id }})">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">No shipments found</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $shipments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Delete Shipment</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <div class="modal-body">
                Are you sure you want to delete this shipment?
            </div>

            <div class="modal-footer">
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        Cancel
                    </button>

                    <button type="submit" class="btn btn-danger">
                        Yes, Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function deleteShipment(id) {
        let form = document.getElementById('deleteForm');
        form.action = "{{ url('admin/shipments') }}/" + id;
        $('#deleteModal').modal('show');
    }
</script>
@endpush
