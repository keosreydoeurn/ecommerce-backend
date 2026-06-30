@extends('admin.layouts.app')

@section('title', 'Categories')

@section('content')
<style>
    .categories-container {
        background: #f0f2f7;
        min-height: 100vh;
        padding: 20px 0;
    }

    .categories-container .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px 28px;
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
    }

    .categories-container .page-header h2 {
        color: #1a1a2e;
        font-size: 26px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .categories-container .page-header h2 i {
        color: #f5c842;
    }

    .categories-container .page-header .header-actions {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .categories-container .page-header .btn-add {
        background: linear-gradient(135deg, #f5c842, #d4a82c);
        color: #ffffff;
        border: none;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .categories-container .page-header .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 200, 66, 0.3);
        color: #ffffff;
    }

    .categories-container .page-header .btn-add i {
        font-size: 14px;
    }

    /* Alert Styles */
    .categories-container .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: none;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .categories-container .alert-success {
        background: rgba(52, 211, 153, 0.12);
        color: #059669;
        border-left: 4px solid #34d399;
    }

    .categories-container .alert-danger {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
        border-left: 4px solid #ef4444;
    }

    .categories-container .alert i {
        font-size: 20px;
    }

    /* Table Card */
    .categories-container .table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        overflow: hidden;
        padding: 20px;
    }

    .categories-container .table-card .table-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .categories-container .table-card .table-toolbar .search-box {
        position: relative;
        flex: 1;
        max-width: 300px;
    }

    .categories-container .table-card .table-toolbar .search-box input {
        width: 100%;
        padding: 10px 16px 10px 42px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
        transition: all 0.3s;
    }

    .categories-container .table-card .table-toolbar .search-box input:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        background: #ffffff;
        outline: none;
    }

    .categories-container .table-card .table-toolbar .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    .categories-container .table-card .table-toolbar .stats-info {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .categories-container .table-card .table-toolbar .stats-info .stat-item {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 14px;
        color: #6b7280;
    }

    .categories-container .table-card .table-toolbar .stats-info .stat-item strong {
        color: #1a1a2e;
        font-weight: 700;
    }

    .categories-container .table-card .table-toolbar .stats-info .stat-item .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #f5c842;
        display: inline-block;
    }

    /* Table Styles */
    .categories-container .table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .categories-container .table thead th {
        background: #f8f9fc;
        color: #6b7280;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .categories-container .table tbody td {
        padding: 14px 16px;
        color: #1a1a2e;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .categories-container .table tbody tr:hover td {
        background: #f8f9fc;
    }

    .categories-container .table tbody tr:last-child td {
        border-bottom: none;
    }

    .categories-container .table .category-id {
        color: #9ca3af;
        font-weight: 600;
        font-size: 13px;
    }

    .categories-container .table .category-name {
        font-weight: 600;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .categories-container .table .category-name .color-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        display: inline-block;
        border: 2px solid #e5e7eb;
    }

    .categories-container .table .category-slug {
        color: #6b7280;
        font-size: 13px;
        background: #f3f4f6;
        padding: 2px 12px;
        border-radius: 20px;
        display: inline-block;
    }

    .categories-container .table .products-count {
        background: rgba(245, 200, 66, 0.12);
        color: #d97706;
        padding: 2px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
    }

    .categories-container .table .products-count.zero {
        background: #f3f4f6;
        color: #9ca3af;
    }

    .categories-container .table .created-date {
        color: #6b7280;
        font-size: 13px;
    }

    /* Action Buttons */
    .categories-container .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .categories-container .btn-action {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .categories-container .btn-action.edit {
        background: rgba(245, 200, 66, 0.08);
        color: #d97706;
    }

    .categories-container .btn-action.edit:hover {
        background: rgba(245, 200, 66, 0.16);
        transform: scale(1.05);
    }

    .categories-container .btn-action.delete {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }

    .categories-container .btn-action.delete:hover {
        background: rgba(239, 68, 68, 0.16);
        transform: scale(1.05);
    }

    /* DataTables Overrides */
    .categories-container .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #e5e7eb !important;
        color: #6b7280 !important;
        background: #ffffff !important;
        margin: 0 3px;
    }

    .categories-container .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #f5c842, #d4a82c) !important;
        color: #ffffff !important;
        border-color: #f5c842 !important;
    }

    .categories-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f3f4f6 !important;
        color: #1a1a2e !important;
        border-color: #d1d5db !important;
    }

    .categories-container .dataTables_wrapper .dataTables_filter input {
        padding: 8px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
        transition: all 0.3s;
    }

    .categories-container .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        background: #ffffff;
        outline: none;
    }

    .categories-container .dataTables_wrapper .dataTables_length select {
        padding: 8px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
    }

    .categories-container .dataTables_wrapper .dataTables_info {
        color: #6b7280;
        font-size: 14px;
        padding-top: 16px;
    }

    /* Empty State */
    .categories-container .empty-state {
        text-align: center;
        padding: 60px 20px;
    }

    .categories-container .empty-state .empty-icon {
        font-size: 64px;
        color: #d1d5db;
        margin-bottom: 16px;
    }

    .categories-container .empty-state h4 {
        color: #1a1a2e;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .categories-container .empty-state p {
        color: #6b7280;
        font-size: 14px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .categories-container .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 20px;
        }

        .categories-container .page-header h2 {
            font-size: 22px;
        }

        .categories-container .page-header .btn-add {
            width: 100%;
            justify-content: center;
        }

        .categories-container .table-card {
            padding: 12px;
            overflow-x: auto;
        }

        .categories-container .table-card .table-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .categories-container .table-card .table-toolbar .search-box {
            max-width: 100%;
        }

        .categories-container .table-card .table-toolbar .stats-info {
            flex-wrap: wrap;
        }

        .categories-container .table thead th,
        .categories-container .table tbody td {
            padding: 10px 12px;
            font-size: 13px;
        }

        .categories-container .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .categories-container .dataTables_wrapper .dataTables_filter {
            width: 100%;
        }

        .categories-container .dataTables_wrapper .dataTables_filter input {
            width: 100%;
        }

        .categories-container .dataTables_wrapper .dataTables_length {
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .categories-container .page-header h2 {
            font-size: 20px;
        }

        .categories-container .table thead th,
        .categories-container .table tbody td {
            padding: 8px 10px;
            font-size: 12px;
        }

        .categories-container .btn-action {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }
    }
</style>

<div class="categories-container">
    <!-- Page Header -->
    <div class="page-header">
        <h2>
            <i class="fas fa-tags"></i> Categories
        </h2>
        <div class="header-actions">
            <a href="{{ route('admin.categories.create') }}" class="btn-add">
                <i class="fas fa-plus"></i> Add Category
            </a>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i>
            {{ session('error') }}
        </div>
    @endif

    <!-- Categories Table -->
    <div class="table-card">
        <div class="table-toolbar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search categories...">
            </div>
            <div class="stats-info">
                <span class="stat-item">
                    <span class="dot"></span>
                    <strong>{{ $categories->count() }}</strong> Total Categories
                </span>
            </div>
        </div>

        <table class="table table-hover" id="categoriesTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Created</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td><span class="category-id">#{{ $category->id }}</span></td>
                    <td>
                        <div class="category-name">
                            <span class="color-dot" style="background: {{ $category->color ?? '#f5c842' }};"></span>
                            {{ $category->name }}
                        </div>
                    </td>
                    <td><span class="category-slug">{{ $category->slug }}</span></td>
                    <td>
                        <span class="products-count {{ ($category->products_count ?? 0) == 0 ? 'zero' : '' }}">
                            {{ $category->products_count ?? 0 }}
                        </span>
                    </td>
                    <td><span class="created-date">{{ $category->created_at ? $category->created_at->format('M d, Y') : 'N/A' }}</span></td>
                    <td style="text-align:center;">
                        <div class="action-buttons" style="justify-content:center;">
                            <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-action edit" title="Edit Category">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline delete-form" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action delete" title="Delete Category">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <div class="empty-icon"><i class="fas fa-tags"></i></div>
                            <h4>No Categories Found</h4>
                            <p>Start by adding your first category.</p>
                            <a href="{{ route('admin.categories.create') }}" class="btn-add" style="display:inline-flex; margin-top: 16px;">
                                <i class="fas fa-plus"></i> Add Category
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#categoriesTable').DataTable({
            order: [[0, 'desc']],
            pageLength: 10,
            responsive: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ categories",
                infoEmpty: "No categories found",
                infoFiltered: "(filtered from _MAX_ total categories)"
            }
        });

        // Custom search
        $('#tableSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Delete confirmation
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            var categoryName = $(this).closest('tr').find('.category-name').text().trim();
            if (confirm('⚠️ Are you sure you want to delete category "' + categoryName + '"?\nThis action cannot be undone.')) {
                this.submit();
            }
        });
    });
</script>
@endpush
@endsection
