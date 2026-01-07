@extends('admin.layout')

@section('title', 'Ангилал - Админ Хэсэг')

@section('content')
<style>
.menu-builder {
    background: white;
    border-radius: 8px;
    padding: 2rem;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.menu-item {
    background: #f8f9fa;
    border: 2px solid #dee2e6;
    border-radius: 6px;
    margin-bottom: 0.75rem;
    transition: all 0.2s;
}

.menu-item:hover {
    border-color: #3498db;
    box-shadow: 0 2px 8px rgba(52, 152, 219, 0.2);
}

.menu-item.dragging {
    opacity: 0.5;
    transform: scale(0.98);
}

.menu-item-header {
    display: flex;
    align-items: center;
    padding: 1rem;
    cursor: move;
    gap: 1rem;
}

.drag-handle {
    color: #95a5a6;
    font-size: 1.5rem;
    cursor: grab;
    user-select: none;
}

.drag-handle:active {
    cursor: grabbing;
}

.menu-item-content {
    flex: 1;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.menu-item-title {
    font-weight: 600;
    color: #2c3e50;
    font-size: 1rem;
}

.menu-item-badge {
    padding: 0.25rem 0.75rem;
    border-radius: 12px;
    font-size: 0.75rem;
    font-weight: 500;
}

.badge-articles {
    background: #e3f2fd;
    color: #1976d2;
}

.badge-active {
    background: #d4edda;
    color: #155724;
}

.badge-inactive {
    background: #f8d7da;
    color: #721c24;
}

.menu-item-actions {
    display: flex;
    gap: 0.5rem;
}

.btn-icon {
    padding: 0.5rem 0.75rem;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 0.875rem;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    transition: all 0.2s;
}

.btn-expand {
    background: #ecf0f1;
    color: #2c3e50;
}

.btn-expand:hover {
    background: #bdc3c7;
}

.btn-edit {
    background: #3498db;
    color: white;
}

.btn-edit:hover {
    background: #2980b9;
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
}

.menu-children {
    margin-left: 3rem;
    margin-top: 0.5rem;
    padding-left: 1rem;
    border-left: 3px solid #3498db;
}

.menu-children.collapsed {
    display: none;
}

.child-menu-item {
    background: white;
    border: 2px solid #e3f2fd;
}

.child-menu-item:hover {
    border-color: #3498db;
}

.child-indicator {
    color: #3498db;
    font-weight: bold;
}

.drag-over {
    border-color: #27ae60 !important;
    background: #d4edda !important;
    transform: scale(1.02);
}

.empty-state {
    text-align: center;
    padding: 3rem;
    color: #7f8c8d;
}

.empty-state-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}
</style>

<div>
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
        <div>
            <h1 style="font-size: 2rem; color: #2c3e50; margin: 0;">Цэсний удирдлага</h1>
            <p style="color: #7f8c8d; margin-top: 0.5rem;">Drag & Drop ашиглан цэсний эрэмбийг өөрчлөнө үү</p>
        </div>
        @if(Auth::user()->hasPermission('add_categories'))
        <a href="{{ route('admin.categories.create') }}" style="padding: 0.75rem 1.5rem; background: #27ae60; color: white; text-decoration: none; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
            <span style="font-size: 1.2rem;">+</span>
            Шинэ ангилал
        </a>
        @endif
    </div>
    
    <div class="menu-builder" id="menu-builder">
        @forelse($parentCategories as $category)
            <div class="menu-item" data-id="{{ $category->id }}" data-parent="true" draggable="true">
                <div class="menu-item-header">
                    <span class="drag-handle">⋮⋮</span>
                    <div class="menu-item-content">
                        <span class="menu-item-title">{{ $category->name }}</span>
                        <span class="menu-item-badge badge-articles">{{ $category->articles()->count() }} мэдээ</span>
                        @if($category->is_active)
                            <span class="menu-item-badge badge-active">Идэвхтэй</span>
                        @else
                            <span class="menu-item-badge badge-inactive">Идэвхгүй</span>
                        @endif
                        @if($category->children->count() > 0)
                            <span class="menu-item-badge" style="background: #fff3cd; color: #856404;">{{ $category->children->count() }} дэд цэс</span>
                        @endif
                    </div>
                    <div class="menu-item-actions">
                        @if($category->children->count() > 0)
                            <button class="btn-icon btn-expand" onclick="toggleChildren({{ $category->id }})">
                                <span id="expand-icon-{{ $category->id }}">▼</span>
                            </button>
                        @endif
                        @if(Auth::user()->hasPermission('edit_categories'))
                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn-icon btn-edit">
                            ✏️ Засах
                        </a>
                        @endif
                        @if(Auth::user()->hasPermission('delete_categories'))
                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" 
                              onsubmit="return confirm('Энэ ангилалыг устгахдаа итгэлтэй байна уу?');" 
                              style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-icon btn-delete">
                                🗑️ Устгах
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                
                @if($category->children->count() > 0)
                    <div class="menu-children" id="children-{{ $category->id }}">
                        @foreach($category->children as $child)
                            <div class="menu-item child-menu-item" data-id="{{ $child->id }}" data-parent-id="{{ $category->id }}" draggable="true">
                                <div class="menu-item-header" style="cursor: move;">
                                    <span class="drag-handle" style="font-size: 1rem; color: #bdc3c7;">⋮⋮</span>
                                    <span class="child-indicator">└─</span>
                                    <div class="menu-item-content">
                                        <span class="menu-item-title">{{ $child->name }}</span>
                                        <span class="menu-item-badge badge-articles">{{ $child->articles()->count() }} мэдээ</span>
                                        @if($child->is_active)
                                            <span class="menu-item-badge badge-active">Идэвхтэй</span>
                                        @else
                                            <span class="menu-item-badge badge-inactive">Идэвхгүй</span>
                                        @endif
                                    </div>
                                    <div class="menu-item-actions">
                                        @if(Auth::user()->hasPermission('edit_categories'))
                                        <a href="{{ route('admin.categories.edit', $child->id) }}" class="btn-icon btn-edit">
                                            ✏️ Засах
                                        </a>
                                        @endif
                                        @if(Auth::user()->hasPermission('delete_categories'))
                                        <form action="{{ route('admin.categories.destroy', $child->id) }}" method="POST" 
                                              onsubmit="return confirm('Энэ ангилалыг устгахдаа итгэлтэй байна уу?');" 
                                              style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-delete">
                                                🗑️ Устгах
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3 style="color: #2c3e50; margin-bottom: 0.5rem;">Ангилал олдсонгүй</h3>
                <p style="color: #7f8c8d;">Эхний ангилалаа үүсгэж эхлээрэй!</p>
            </div>
        @endforelse
    </div>
</div>

<script>
function toggleChildren(categoryId) {
    const childrenDiv = document.getElementById(`children-${categoryId}`);
    const icon = document.getElementById(`expand-icon-${categoryId}`);
    
    if (childrenDiv.classList.contains('collapsed')) {
        childrenDiv.classList.remove('collapsed');
        icon.textContent = '▼';
    } else {
        childrenDiv.classList.add('collapsed');
        icon.textContent = '▶';
    }
}

let draggedElement = null;
let draggedChildren = [];

const builder = document.getElementById('menu-builder');
const parentItems = builder.querySelectorAll('.menu-item[data-parent="true"]');
const childItems = builder.querySelectorAll('.child-menu-item');

// Parent item drag handlers
parentItems.forEach(item => {
    item.addEventListener('dragstart', function(e) {
        draggedElement = this;
        this.classList.add('dragging');
        
        // Get children
        const categoryId = this.getAttribute('data-id');
        const childrenContainer = document.getElementById(`children-${categoryId}`);
        if (childrenContainer) {
            draggedChildren = Array.from(childrenContainer.querySelectorAll('.child-menu-item'));
            draggedChildren.forEach(child => child.style.opacity = '0.3');
        }
        
        e.dataTransfer.effectAllowed = 'move';
    });

    item.addEventListener('dragend', function(e) {
        this.classList.remove('dragging');
        draggedChildren.forEach(child => child.style.opacity = '1');
        parentItems.forEach(i => i.classList.remove('drag-over'));
        
        saveOrder();
        draggedChildren = [];
    });

    item.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        
        if (draggedElement !== this) {
            this.classList.add('drag-over');
        }
    });

    item.addEventListener('dragleave', function(e) {
        if (!this.contains(e.relatedTarget)) {
            this.classList.remove('drag-over');
        }
    });

    item.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('drag-over');
        
        if (draggedElement !== this && draggedElement) {
            const rect = this.getBoundingClientRect();
            const midpoint = rect.top + rect.height / 2;
            
            if (e.clientY < midpoint) {
                builder.insertBefore(draggedElement, this);
            } else {
                builder.insertBefore(draggedElement, this.nextSibling);
            }
        }
    });
});

// Child item drag handlers
childItems.forEach(child => {
    child.addEventListener('dragstart', function(e) {
        draggedElement = this;
        this.classList.add('dragging');
        e.dataTransfer.effectAllowed = 'move';
    });

    child.addEventListener('dragend', function(e) {
        this.classList.remove('dragging');
        childItems.forEach(c => c.classList.remove('drag-over'));
        saveChildOrder();
    });

    child.addEventListener('dragover', function(e) {
        e.preventDefault();
        e.dataTransfer.dropEffect = 'move';
        
        if (draggedElement !== this && draggedElement.classList.contains('child-menu-item')) {
            const draggedParentId = draggedElement.getAttribute('data-parent-id');
            const thisParentId = this.getAttribute('data-parent-id');
            
            // Only allow reordering within same parent
            if (draggedParentId === thisParentId) {
                this.classList.add('drag-over');
            }
        }
    });

    child.addEventListener('dragleave', function(e) {
        if (!this.contains(e.relatedTarget)) {
            this.classList.remove('drag-over');
        }
    });

    child.addEventListener('drop', function(e) {
        e.preventDefault();
        this.classList.remove('drag-over');
        
        if (draggedElement !== this && draggedElement.classList.contains('child-menu-item')) {
            const draggedParentId = draggedElement.getAttribute('data-parent-id');
            const thisParentId = this.getAttribute('data-parent-id');
            
            // Only allow reordering within same parent
            if (draggedParentId === thisParentId) {
                const rect = this.getBoundingClientRect();
                const midpoint = rect.top + rect.height / 2;
                const container = this.parentElement;
                
                if (e.clientY < midpoint) {
                    container.insertBefore(draggedElement, this);
                } else {
                    container.insertBefore(draggedElement, this.nextSibling);
                }
            }
        }
    });
});

function saveChildOrder() {
    // Get all parent categories and their children order
    const updates = [];
    
    parentItems.forEach(parent => {
        const parentId = parent.getAttribute('data-id');
        const childrenContainer = document.getElementById(`children-${parentId}`);
        
        if (childrenContainer) {
            const children = childrenContainer.querySelectorAll('.child-menu-item');
            children.forEach((child, index) => {
                updates.push({
                    id: child.getAttribute('data-id'),
                    order: index + 1
                });
            });
        }
    });
    
    if (updates.length > 0) {
        fetch('{{ route("admin.categories.reorder") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ order: updates })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                console.log('Child order saved successfully');
            }
        })
        .catch(error => console.error('Error:', error));
    }
}

function saveOrder() {
    const items = builder.querySelectorAll('.menu-item[data-parent="true"]');
    const order = [];
    
    items.forEach((item, index) => {
        order.push({
            id: item.getAttribute('data-id'),
            order: index + 1
        });
    });
    
    fetch('{{ route("admin.categories.reorder") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ order: order })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Order saved successfully');
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endsection
