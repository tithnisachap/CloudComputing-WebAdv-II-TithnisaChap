@extends('layouts.app')

@section('title', 'Manage Invitations')

@section('content')
<div class="col-span-4"> {{-- Adjusted to col-span-4 to take full width --}}
    <div class="bg-white p-8 rounded-lg shadow-md space-y-8">
        <h2 class="text-2xl font-bold mb-6">Invite New User</h2>

        {{-- Success/Error Messages --}}
        @if (session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4" role="alert">
                <p class="font-bold">Success</p>
                <p>{{ session('success') }}</p>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4" role="alert">
                <p class="font-bold">Please fix the following errors:</p>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.invite.store') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="example@ministry.gov" class="w-full mt-1 px-4 py-3 rounded-lg bg-gray-50 border border-gray-300" required>
            </div>
            <div>
                <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                <select id="role" name="role" class="w-full mt-1 px-4 py-3 rounded-lg bg-gray-50 border border-gray-300" required>
                    <option value="borrower" @selected(old('role') == 'borrower')>Officer (Borrower)</option>
                    <option value="admin" @selected(old('role') == 'admin')>Administrator</option>
                </select>
            </div>
            <button type="submit" class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700">Send Invitation</button>
        </form>

        <h2 class="text-2xl font-bold mt-10 mb-6">Sent Invitations</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-gray-50 border-b-2 border-gray-200">
                        <th class="p-3 font-semibold text-sm">Email</th>
                        <th class="p-3 font-semibold text-sm">Role</th>
                        <th class="p-3 font-semibold text-sm">Token</th>
                        <th class="p-3 font-semibold text-sm">Expires At</th>
                        <th class="p-3 font-semibold text-sm">Created At</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invitations as $invite)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="p-3 text-sm">{{ $invite->email }}</td>
                        <td class="p-3 text-sm">{{ ucfirst($invite->role) }}</td>
                        <td class="p-3 text-sm">{{ $invite->token }}</td>
                        <td class="p-3 text-sm">{{ $invite->expires_at->format('M d, Y H:i') }}</td>
                        <td class="p-3 text-sm">{{ $invite->created_at->format('M d, Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="p-3 text-center text-gray-500">No invitations sent yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
