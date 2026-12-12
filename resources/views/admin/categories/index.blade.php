@extends('layouts.admin')
@section('title', 'Categories')
@section('heading', 'Categories Management')

@section('content')
    <div class="adm-grid-main">
        <div class="adm-card adm-table-wrap">
            <table class="adm-table">
                <thead><tr><th>Name</th><th>Slug</th><th>Products</th><th>Featured</th><th>Action</th></tr></thead>
                <tbody>
                    @foreach($categories as $category)
                        <tr>
                            <td><span style="display:inline-block;width:12px;height:12px;border-radius:4px;background:{{ $category->color_hex }};margin-right:6px;"></span><strong>{{ $category->name }}</strong></td>
                            <td><code>{{ $category->slug }}</code></td>
                            <td>{{ $category->products_count }}</td>
                            <td><span class="badge badge-{{ $category->is_featured ? 'teal' : 'slate' }}">{{ $category->is_featured ? 'Yes' : 'No' }}</span></td>
                            <td>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="adm-btn adm-btn-danger adm-btn-sm">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="adm-card">
            <h3 style="margin-bottom:14px;">Add Category</h3>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="adm-field"><label class="adm-label">Name</label><input type="text" name="name" required class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Parent</label><select name="parent_id" class="adm-select"><option value="">Root Category</option>@foreach($parents as $p)<option value="{{ $p->id }}">{{ $p->name }}</option>@endforeach</select></div>
                <div class="adm-field"><label class="adm-label">Accent Color</label><input type="text" name="color_hex" value="#FF6B2B" class="adm-input"></div>
                <div class="adm-field"><label class="adm-label">Sort Order</label><input type="number" name="sort_order" value="0" class="adm-input"></div>
                <div class="adm-field"><label><input type="checkbox" name="is_featured" value="1"> Featured on Homepage</label></div>
                <button type="submit" class="adm-btn adm-btn-primary">Create Category</button>
            </form>
        </div>
    </div>
@endsection
