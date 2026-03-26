@extends('layouts.app')

@section('title', 'Employees')

@section('content')

{{-- Google Fonts --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500&family=Playfair+Display:wght@500&display=swap" rel="stylesheet">

<style>
    .emp-wrap * { box-sizing: border-box; }
    .emp-wrap { font-family: 'DM Sans', sans-serif; min-height: 100vh; background: #f5f5f2; padding: 32px 24px; }
    .emp-inner { max-width: 1100px; margin: 0 auto; }

    /* Topbar */
    .emp-topbar { display: flex; align-items: flex-end; justify-content: space-between; margin-bottom: 28px; gap: 16px; flex-wrap: wrap; }
    .emp-heading { font-family: 'Playfair Display', serif; font-size: 32px; color: #1a1a18; font-weight: 500; line-height: 1.1; }
    .emp-subheading { font-size: 13px; color: #888780; margin-top: 4px; }
    .emp-topbar-right { display: flex; align-items: center; gap: 12px; }
    .emp-search { display: flex; align-items: center; gap: 8px; background: #fff; border: 0.5px solid #d3d1c7; border-radius: 8px; padding: 8px 14px; font-size: 13px; color: #888780; width: 220px; }
    .emp-search svg { width: 14px; height: 14px; flex-shrink: 0; color: #b4b2a9; }
    .emp-search input { border: none; outline: none; background: transparent; font-family: 'DM Sans', sans-serif; font-size: 13px; color: #1a1a18; width: 100%; }
    .emp-search input::placeholder { color: #b4b2a9; }
    .btn-add { display: inline-flex; align-items: center; gap: 6px; background: #185FA5; color: #E6F1FB; border: none; border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 500; cursor: pointer; font-family: 'DM Sans', sans-serif; text-decoration: none; white-space: nowrap; transition: background 0.15s; }
    .btn-add:hover { background: #0C447C; color: #E6F1FB; text-decoration: none; }
    .btn-add svg { width: 14px; height: 14px; }

    /* Stats */
    .emp-stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 24px; }
    @media (max-width: 768px) { .emp-stats { grid-template-columns: repeat(2, 1fr); } }
    .stat-card { background: #fff; border: 0.5px solid #d3d1c7; border-radius: 10px; padding: 16px 18px; }
    .stat-label { font-size: 11px; color: #888780; text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 8px; }
    .stat-value { font-size: 26px; font-weight: 500; color: #1a1a18; line-height: 1; }
    .stat-note { font-size: 11px; color: #1D9E75; margin-top: 5px; }
    .stat-note.neutral { color: #888780; }

    /* Filter pills */
    .emp-filters { display: flex; align-items: center; gap: 8px; margin-bottom: 16px; flex-wrap: wrap; }
    .filter-pill { padding: 5px 14px; border-radius: 20px; border: 0.5px solid #d3d1c7; font-size: 12px; cursor: pointer; background: #fff; color: #888780; font-family: 'DM Sans', sans-serif; transition: all 0.15s; }
    .filter-pill.active { background: #E6F1FB; border-color: #B5D4F4; color: #185FA5; font-weight: 500; }
    .filter-count { margin-left: auto; font-size: 12px; color: #888780; }

    /* Table */
    .emp-table-wrap { background: #fff; border: 0.5px solid #d3d1c7; border-radius: 12px; overflow: hidden; }
    .emp-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
    .emp-table thead tr { border-bottom: 0.5px solid #d3d1c7; background: #f5f5f2; }
    .emp-table th { padding: 11px 20px; text-align: left; font-size: 11px; color: #888780; text-transform: uppercase; letter-spacing: 0.07em; font-weight: 500; }
    .emp-table th:last-child { text-align: right; }
    .emp-table td { padding: 14px 20px; border-bottom: 0.5px solid #e8e6e0; vertical-align: middle; }
    .emp-table tbody tr:last-child td { border-bottom: none; }
    .emp-table tbody tr { transition: background 0.1s; cursor: default; }
    .emp-table tbody tr:hover { background: #fafaf7; }

    /* Avatar */
    .emp-avatar { width: 34px; height: 34px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-size: 12px; font-weight: 500; flex-shrink: 0; }
    .av-blue  { background: #E6F1FB; color: #185FA5; }
    .av-teal  { background: #E1F5EE; color: #0F6E56; }
    .av-purple{ background: #EEEDFE; color: #534AB7; }
    .av-amber { background: #FAEEDA; color: #854F0B; }
    .av-coral { background: #FAECE7; color: #993C1D; }
    .emp-name { font-size: 13px; font-weight: 500; color: #1a1a18; }
    .emp-id   { font-size: 11px; color: #b4b2a9; }
    .emp-cell { font-size: 13px; color: #5F5E5A; }
    .salary-cell { font-size: 13px; font-weight: 500; color: #1a1a18; }

    /* Actions */
    .action-link { font-size: 12px; font-weight: 500; padding: 5px 10px; border-radius: 6px; text-decoration: none; transition: background 0.12s; }
    .action-edit { color: #185FA5; }
    .action-edit:hover { background: #E6F1FB; color: #185FA5; text-decoration: none; }
    .action-delete { color: #A32D2D; }
    .action-delete:hover { background: #FCEBEB; color: #A32D2D; text-decoration: none; }
    .action-delete-btn { background: none; border: none; cursor: pointer; font-family: 'DM Sans', sans-serif; }

    /* Empty state */
    .emp-empty { padding: 60px 20px; text-align: center; color: #b4b2a9; font-size: 14px; }

    /* Pagination */
    .emp-pagination { margin-top: 20px; display: flex; justify-content: center; }
    .emp-pagination .pagination { display: flex; gap: 4px; list-style: none; padding: 0; margin: 0; }
    .emp-pagination .page-item .page-link { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 8px; border: 0.5px solid #d3d1c7; font-size: 13px; color: #5F5E5A; text-decoration: none; background: #fff; transition: all 0.12s; }
    .emp-pagination .page-item.active .page-link { background: #185FA5; color: #E6F1FB; border-color: #185FA5; }
    .emp-pagination .page-item .page-link:hover { background: #E6F1FB; border-color: #B5D4F4; color: #185FA5; }

    /* Unauthorised */
    .emp-unauth { background: #FCEBEB; border-left: 3px solid #E24B4A; border-radius: 0 8px 8px 0; padding: 14px 18px; display: flex; align-items: center; gap: 10px; font-size: 13px; color: #A32D2D; }
    .emp-unauth svg { width: 16px; height: 16px; flex-shrink: 0; }

    /* Delete modal */
    .modal-backdrop { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.32); z-index: 500; align-items: center; justify-content: center; padding: 24px; }
    .modal-backdrop.open { display: flex; }
    .modal-box { background: #fff; border-radius: 12px; border: 0.5px solid #d3d1c7; width: 100%; max-width: 400px; overflow: hidden; animation: modal-in 0.18s ease; }
    @keyframes modal-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: translateY(0); } }
    .modal-header { padding: 20px 24px 0; display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
    .modal-icon-wrap { width: 40px; height: 40px; border-radius: 10px; background: #FCEBEB; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .modal-icon-wrap svg { width: 18px; height: 18px; color: #A32D2D; }
    .modal-close { width: 28px; height: 28px; border-radius: 6px; border: 0.5px solid #d3d1c7; background: transparent; display: flex; align-items: center; justify-content: center; cursor: pointer; color: #888780; font-size: 14px; flex-shrink: 0; line-height: 1; transition: background 0.12s; }
    .modal-close:hover { background: #f5f5f2; }
    .modal-body { padding: 14px 24px 20px; }
    .modal-title { font-family: 'Playfair Display', serif; font-size: 17px; color: #1a1a18; margin-bottom: 6px; }
    .modal-desc { font-size: 13px; color: #888780; line-height: 1.6; }
    .modal-emp-name { font-weight: 500; color: #1a1a18; }
    .modal-divider { height: 0.5px; background: #e8e6e0; }
    .modal-footer { padding: 14px 24px; display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
    .btn-modal-cancel { padding: 8px 16px; border-radius: 8px; border: 0.5px solid #d3d1c7; background: transparent; font-size: 13px; color: #5F5E5A; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background 0.12s; }
    .btn-modal-cancel:hover { background: #f5f5f2; }
    .btn-modal-delete { padding: 8px 16px; border-radius: 8px; border: none; background: #A32D2D; font-size: 13px; font-weight: 500; color: #fff; cursor: pointer; font-family: 'DM Sans', sans-serif; display: inline-flex; align-items: center; gap: 6px; transition: background 0.15s; }
    .btn-modal-delete:hover { background: #791F1F; }
    .btn-modal-delete svg { width: 13px; height: 13px; }
</style>

<div class="emp-wrap">
    <div class="emp-inner">

        {{-- Topbar --}}
        <div class="emp-topbar">
            <div>
                <div class="emp-heading">Employees</div>
                <div class="emp-subheading">Manage your team members</div>
            </div>
            <div class="emp-topbar-right">
                <div class="emp-search">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                    <input type="text" placeholder="Search employees…">
                </div>
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('employees.create') }}" class="btn-add">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v12M6 12h12"/>
                        </svg>
                        Add Employee
                    </a>
                @endif
            </div>
        </div>

        {{-- Stats --}}
        <div class="emp-stats">
            <div class="stat-card">
                <div class="stat-label">Total Employees</div>
                <div class="stat-value">{{ $employees->total() ?? 0 }}</div>
                <div class="stat-note neutral">all records</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Active</div>
                <div class="stat-value">{{ $employees->total() ?? 0 }}</div>
                <div class="stat-note">on the team</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Avg Salary</div>
                <div class="stat-value">₱{{ number_format($employees->avg('salary') ?? 0, 0) }}</div>
                <div class="stat-note neutral">per month</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">This page</div>
                <div class="stat-value">{{ $employees->count() }}</div>
                <div class="stat-note neutral">of {{ $employees->total() }}</div>
            </div>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div style="background:#E1F5EE;border-left:3px solid #1D9E75;border-radius:0 8px 8px 0;padding:12px 16px;font-size:13px;color:#0F6E56;margin-bottom:16px;display:flex;align-items:center;gap:8px;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="emp-table-wrap">
            <table class="emp-table">
                <thead>
                    <tr>
                        <th style="width:35%">Employee</th>
                        <th style="width:25%">Position</th>
                        <th style="width:20%">Salary</th>
                        @if(auth()->user()->role === 'admin')
                            <th style="width:20%">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $employee)
                        @php
                            $colors = ['av-blue','av-teal','av-purple','av-amber','av-coral'];
                            $color  = $colors[$index % count($colors)];
                            $initials = strtoupper(substr($employee->name, 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div class="emp-avatar {{ $color }}">{{ $initials }}</div>
                                    <div>
                                        <div class="emp-name">{{ $employee->name }}</div>
                                        <div class="emp-id">#{{ $employee->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="emp-cell">{{ $employee->position }}</td>
                            <td class="salary-cell">₱{{ number_format($employee->salary, 0) }}</td>
                            @if(auth()->user()->role === 'admin')
                                <td style="text-align:right;">
                                    <a href="{{ route('employees.edit', $employee->id) }}" class="action-link action-edit">Edit</a>
                                    <button type="button"
                                            class="action-link action-delete action-delete-btn"
                                            onclick="openDeleteModal({{ $employee->id }}, '{{ addslashes($employee->name) }}')">
                                        Delete
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 4 : 3 }}" class="emp-empty">
                                No employees found. Add one to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if(isset($employees) && method_exists($employees, 'links'))
            <div class="emp-pagination">
                {{ $employees->links() }}
            </div>
        @endif

    </div>
</div>


{{-- ── Delete confirmation modal ── --}}
<div class="modal-backdrop" id="deleteModal">
    <div class="modal-box">
        <div class="modal-header">
            <div class="modal-icon-wrap">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <button class="modal-close" onclick="closeDeleteModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="modal-title">Remove employee?</div>
            <p class="modal-desc">
                You're about to permanently delete
                <span class="modal-emp-name" id="modalEmpName"></span>.
                This action cannot be undone.
            </p>
        </div>
        <div class="modal-divider"></div>
        <div class="modal-footer">
            <button type="button" class="btn-modal-cancel" onclick="closeDeleteModal()">Cancel</button>
            <form id="deleteForm" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-modal-delete">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6"/>
                    </svg>
                    Yes, remove
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const baseDestroyUrl = '{{ url('employees') }}';

    function openDeleteModal(id, name) {
        document.getElementById('modalEmpName').textContent = name;
        document.getElementById('deleteForm').action = baseDestroyUrl + '/' + id;
        document.getElementById('deleteModal').classList.add('open');
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('open');
    }

    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>

@endsection