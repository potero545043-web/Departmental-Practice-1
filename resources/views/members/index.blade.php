@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">Member Management</h1>
                <p class="mt-2 text-sm text-slate-500">Add, edit, and remove library members.</p>
            </div>
            <a href="{{ route('members.create') }}" class="inline-flex items-center justify-center rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-800">
                Add Member
            </a>
        </div>

        <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-4 text-left font-medium">Name</th>
                        <th class="px-4 py-4 text-left font-medium">Email</th>
                        <th class="px-4 py-4 text-left font-medium">Phone</th>
                        <th class="px-4 py-4 text-right font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($members as $member)
                        <tr>
                            <td class="px-4 py-4">{{ $member->name }}</td>
                            <td class="px-4 py-4">{{ $member->email }}</td>
                            <td class="px-4 py-4">{{ $member->phone ?? '—' }}</td>
                            <td class="px-4 py-4 text-right">
                                <a href="{{ route('members.edit', $member) }}" class="mr-2 inline-flex rounded-xl border border-slate-200 bg-slate-100 px-3 py-2 text-slate-700 hover:bg-slate-200">Edit</a>
                                <form action="{{ route('members.destroy', $member) }}" method="POST" class="inline-block" onsubmit="return confirm('Delete this member?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-xl bg-rose-500 px-3 py-2 text-white hover:bg-rose-400">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-10 text-center text-slate-500">No members have been added yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
