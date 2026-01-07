@extends('admin.layout')

@section('title', 'Эрхийн зөвшөөрөл - Админ Хэсэг')

@section('content')
<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">{{ $role->display_name }}</h1>
            <p style="color: #7f8c8d; margin-top: 0.5rem;">Энэ эрхийн зөвшөөрөлүүдийг удирдах</p>
        </div>
        <a href="{{ route('admin.roles.index') }}" 
           style="padding: 0.75rem 1.5rem; background: #95a5a6; color: white; text-decoration: none; border-radius: 4px;">
            Буцах
        </a>
    </div>
    
    <form action="{{ route('admin.roles.permissions.update', $role->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="background: white; border-radius: 8px; padding: 2rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            @php
                $tableNameMap = [
                    'articles' => 'Мэдээ',
                    'categories' => 'Ангилал',
                    'tags' => 'Таг',
                    'users' => 'Хэрэглэгч',
                    'roles' => 'Эрх',
                    'comments' => 'Сэтгэгдэл',
                    'pages' => 'Хуудас',
                    'posts' => 'Нийтлэл',
                    'media' => 'Медиа',
                ];
                
                $permissionMap = [
                    'browse' => 'Жагсаалт харах',
                    'read' => 'Дэлгэрэнгүй харах',
                    'edit' => 'Засварлах',
                    'add' => 'Нэмэх',
                    'delete' => 'Устгах',
                ];
            @endphp
            
            @foreach($permissions as $tableName => $tablePermissions)
                <div style="margin-bottom: 2rem; border-bottom: 1px solid #ecf0f1; padding-bottom: 1.5rem;">
                <h3 style="color: #2c3e50; margin-bottom: 1rem; font-size: 1.25rem;">
                    <i class="fas fa-table" style="color: #3498db; margin-right: 0.5rem;"></i>
                    {{ $tableNameMap[$tableName] ?? ucfirst($tableName) }}
                </h3>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                    @foreach($tablePermissions as $permission)
                    @php
                        $keyParts = explode('_', $permission->key);
                        $action = $keyParts[0] ?? '';
                        $displayName = $permissionMap[$action] ?? ucfirst(str_replace('_', ' ', $permission->key));
                    @endphp
                    <label style="display: flex; align-items: center; padding: 0.75rem; background: #f8f9fa; border-radius: 6px; cursor: pointer; transition: all 0.2s;"
                           onmouseover="this.style.background='#e9ecef'"
                           onmouseout="this.style.background='#f8f9fa'">
                        <input type="checkbox" 
                               name="permissions[]" 
                               value="{{ $permission->id }}"
                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                               style="width: 18px; height: 18px; margin-right: 0.75rem; cursor: pointer;">
                        <div>
                            <div style="font-weight: 500; color: #2c3e50; font-size: 0.9rem;">
                                {{ $displayName }}
                            </div>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>
            @endforeach
            
            <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.roles.index') }}" 
                   style="padding: 0.75rem 2rem; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 4px; font-weight: 500;">
                    Цуцлах
                </a>
                <button type="submit" 
                        style="padding: 0.75rem 2rem; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    Хадгалах
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Checkbox animation */
input[type="checkbox"] {
    accent-color: #9b59b6;
}

input[type="checkbox"]:checked + div {
    color: #9b59b6 !important;
}
</style>
@endsection
