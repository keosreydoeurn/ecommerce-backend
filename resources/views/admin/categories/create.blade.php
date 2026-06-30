@extends('admin.layouts.app')

@section('title', 'Create Category')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold" style="color: #1a1a2e;">
                <i class="fas fa-tag me-2" style="color: #6366f1;"></i>Create Category
            </h2>
            <p class="text-muted" style="color: #6b7280 !important; font-size: 14px;">
                Add a new product category
            </p>
        </div>
        <a href="{{ route('admin.categories.index') }}" class="btn" style="background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; padding: 10px 24px; border-radius: 10px; font-weight: 500; transition: all 0.3s; text-decoration: none;">
            <i class="fas fa-arrow-left me-2"></i> Back to Categories
        </a>
    </div>

    <!-- Form Card -->
    <div class="card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
        <div class="card-body" style="padding: 32px;">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf

                <!-- Category Name -->
                <div class="mb-4">
                    <label for="name" class="form-label" style="font-weight: 600; color: #1a1a2e; font-size: 14px;">
                        <i class="fas fa-tag me-2" style="color: #6366f1;"></i> Category Name
                    </label>
                    <input type="text"
                           class="form-control @error('name') is-invalid @enderror"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           style="padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; color: #1a1a2e; transition: all 0.3s; background: #f9fafb;"
                           placeholder="Enter category name...">
                    @error('name')
                        <div class="invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 6px;">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                    <div style="font-size: 12px; color: #9ca3af; margin-top: 6px;">
                        <i class="fas fa-info-circle me-1"></i> Category name must be unique and descriptive
                    </div>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <label for="description" class="form-label" style="font-weight: 600; color: #1a1a2e; font-size: 14px;">
                        <i class="fas fa-align-left me-2" style="color: #8b5cf6;"></i> Description
                    </label>
                    <textarea class="form-control @error('description') is-invalid @enderror"
                              id="description"
                              name="description"
                              rows="4"
                              style="padding: 12px 16px; border: 1px solid #e5e7eb; border-radius: 10px; font-size: 14px; color: #1a1a2e; transition: all 0.3s; background: #f9fafb; resize: vertical; min-height: 120px;"
                              placeholder="Enter category description...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback" style="color: #ef4444; font-size: 13px; margin-top: 6px;">
                            <i class="fas fa-exclamation-circle me-1"></i> {{ $message }}
                        </div>
                    @enderror
                    <div style="font-size: 12px; color: #9ca3af; margin-top: 6px;">
                        <i class="fas fa-info-circle me-1"></i> Optional: Add a brief description of the category
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="d-flex gap-3 mt-4 pt-3" style="border-top: 1px solid #f3f4f6;">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, #6366f1, #8b5cf6); color: #fff; border: none; padding: 12px 32px; border-radius: 10px; font-weight: 600; font-size: 14px; transition: all 0.3s; cursor: pointer;">
                        <i class="fas fa-save me-2"></i> Save Category
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="btn" style="background: #f3f4f6; color: #6b7280; border: 1px solid #e5e7eb; padding: 12px 32px; border-radius: 10px; font-weight: 500; font-size: 14px; transition: all 0.3s; text-decoration: none;">
                        <i class="fas fa-times me-2"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Tips Card -->
    <div class="card mt-4" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 16px; border-left: 4px solid #6366f1;">
        <div class="card-body" style="padding: 20px 24px;">
            <div class="d-flex align-items-start">
                <div style="flex-shrink: 0; width: 40px; height: 40px; background: rgba(99, 102, 241, 0.1); border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 16px;">
                    <i class="fas fa-lightbulb" style="color: #6366f1; font-size: 18px;"></i>
                </div>
                <div>
                    <h6 style="color: #1a1a2e; font-weight: 600; margin-bottom: 4px;">Category Tips</h6>
                    <p style="color: #6b7280; font-size: 14px; margin-bottom: 0; line-height: 1.6;">
                        <i class="fas fa-check-circle me-2" style="color: #34d399;"></i> Use clear, descriptive category names<br>
                        <i class="fas fa-check-circle me-2" style="color: #34d399;"></i> Keep categories organized and logical<br>
                        <i class="fas fa-check-circle me-2" style="color: #34d399;"></i> Add descriptions to help customers find products
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Focus state for inputs */
    .form-control:focus {
        border-color: #6366f1;
        outline: none;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.08);
        background: #ffffff;
    }

    /* Hover effects */
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(99, 102, 241, 0.15);
    }

    .btn-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.06);
    }

    /* Invalid input styling */
    .is-invalid {
        border-color: #ef4444 !important;
        background: rgba(239, 68, 68, 0.02) !important;
    }

    .is-invalid:focus {
        border-color: #ef4444 !important;
        box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .card-body {
            padding: 20px !important;
        }

        .d-flex.gap-3 {
            flex-direction: column;
        }

        .btn, .btn-secondary {
            width: 100%;
            text-align: center;
            justify-content: center;
        }
    }
</style>
@endsection
