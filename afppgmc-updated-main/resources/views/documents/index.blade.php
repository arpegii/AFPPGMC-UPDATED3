<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Documents | Document Tracking System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">
        <!-- Company Logo with Dashboard Link -->
        <div class="p-6 border-b flex items-center justify-center">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Company Logo" class="h-24 w-auto object-contain">
            </a>
        </div>

        <!-- Modules -->
        <nav class="flex-1 p-4 space-y-2">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Modules</h3>

            <a href="{{ route('document.index') }}" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m2 8H7a2 2 0 01-2-2V6a2 2 0 012-2h5l5 5v9a2 2 0 01-2 2z"/>
                </svg>
            Documents
            </a>


            <a href="{{ route('document.index') }}"  class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M20 13V7a2 2 0 00-2-2H6a2 2 0 00-2 2v6m16 0l-3 3m0 0l-3-3m3 3V7"/>
                </svg>
                Incoming
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
                Received
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
                Outgoing
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 9v6m4-6v6"/>
                </svg>
                Hold
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12l2 2l4-4M12 22a10 10 0 110-20 10 10 0 010 20z"/>
                </svg>
                Complete
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-3-3v6m5 4H7a2 2 0 01-2-2V6a2 2 0 012-2h4l2 2h4a2 2 0 012 2v10a2 2 0 01-2 2z"/>
                </svg>
                Logs
            </a>

            <a href="#" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7"/>
                </svg>
                Track
            </a>
        </nav>

        <!-- Settings -->
        <div class="p-4 border-t">
            <h3 class="text-gray-500 uppercase text-xs mb-2">Settings</h3>

            <a href="#" onclick="openPasswordModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 11c0-1.105-.895-2-2-2s-2 .895-2 2 .895 2 2 2 2-.895 2-2zM8 11V7a4 4 0 018 0v4"/>
                </svg>
                Change Password
            </a>

            <a href="#" onclick="openLogoutModal()" class="flex items-center text-gray-700 hover:text-blue-600 px-2 py-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6a2 2 0 012 2v1"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-6 overflow-auto">
        <h1 class="text-2xl font-bold mb-6">Document List</h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white shadow rounded">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="py-2 px-4 border-b">#</th>
                        <th class="py-2 px-4 border-b text-left">Document No.</th>
                        <th class="py-2 px-4 border-b text-left">Requisitioner</th>
                        <th class="py-2 px-4 border-b text-left">Title</th>
                        <th class="py-2 px-4 border-b text-left">Content</th>
                        <th class="py-2 px-4 border-b text-left">Type</th>
                        <th class="py-2 px-4 border-b text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($documents as $document)
                        <tr class="hover:bg-gray-50">
                            <td class="py-2 px-4 border-b text-center">{{ $loop->iteration }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->document_number }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->user->name }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->title }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->content }}</td>
                            <td class="py-2 px-4 border-b">{{ $document->type }}</td>
                            <td class="py-2 px-4 border-b text-center space-x-2">
                                <a href="{{ route('document.show', $document->id) }}" class="text-blue-600 hover:underline">View</a>
                                <a href="{{ route('document.edit', $document->id) }}" class="text-green-600 hover:underline">Edit</a>
                                <form action="{{ route('document.destroy', $document->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-4 px-4 text-center text-gray-500">No documents found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Add New Document Button -->
        <div class="mt-6">
            <button onclick="openAddDocumentModal()" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                + Add New Document
            </button>
        </div>
    </main>
</div>

<!-- Add Document Modal -->
<div id="addDocumentModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden z-50">
    <div class="bg-white rounded-lg w-96 p-6 relative">
        <h2 class="text-xl font-bold mb-4">Add New Document</h2>

        <form action="{{ route('document.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-2">
                <label class="block text-gray-700 mb-1">Document Number</label>
<input type="text" name="document_number" value="{{ $documentNumber }}" class="w-full p-2 border rounded" readonly>

            </div>

            <div class="mb-2">
                <label class="block text-gray-700 mb-1">Title</label>
                <input type="text" name="title" class="w-full p-2 border rounded" required>
            </div>

            <div class="mb-2">
                <label class="block text-gray-700 mb-1">Content</label>
                <textarea name="content" class="w-full p-2 border rounded" rows="3" required></textarea>
            </div>

            <div class="mb-2">
                <label class="block text-gray-700 mb-1">Type</label>
                <select name="type" class="w-full p-2 border rounded" required>
                    <option value="Incoming">Incoming</option>
                    <option value="Received">Received</option>
                    <option value="Outgoing">Outgoing</option>
                    <option value="Hold">Hold</option>
                    <option value="Complete">Complete</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 mb-1">Upload File</label>
                <input type="file" name="file" class="w-full border p-2 rounded">
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" onclick="closeAddDocumentModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Add Document</button>
            </div>
        </form>

        <button onclick="closeAddDocumentModal()" class="absolute top-2 right-2 text-gray-500 hover:text-gray-800 font-bold">&times;</button>
    </div>
</div>

<!-- Scripts -->
<script>
    function openAddDocumentModal() { document.getElementById('addDocumentModal').classList.remove('hidden'); }
    function closeAddDocumentModal() { document.getElementById('addDocumentModal').classList.add('hidden'); }

    function openPasswordModal() { document.getElementById('passwordModal')?.classList.remove('hidden'); }
    function closePasswordModal() { document.getElementById('passwordModal')?.classList.add('hidden'); }

    function openLogoutModal() { 
        const modal = document.getElementById('logoutModal'); 
        modal?.classList.remove('hidden'); 
        modal?.classList.add('flex'); 
    }
    function closeLogoutModal() { 
        const modal = document.getElementById('logoutModal'); 
        modal?.classList.add('hidden'); 
        modal?.classList.remove('flex'); 
    }
</script>

</body>
</html>
