@extends('layouts.admin')

@section('content')
    <div class="container mx-auto px-4 py-6 sm:px-6 lg:px-8">
        <div class="mb-4">
            <a href="{{ route('admin.logs') }}">
                <h1 class="text-lg sm:text-xl md:text-2xl font-semibold hover:text-green-600 transition truncate">📊 Log Aktivitas Sistem</h1>
            </a>
        </div>

        <!-- Bulk Actions Bar -->
        <div class="bg-white rounded-xl shadow-md p-4 mb-4">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="ml-2 text-sm font-medium text-gray-700">Pilih Semua</span>
                    </label>
                    <span id="selectedCount" class="text-sm text-gray-500">0 item dipilih</span>
                </div>
                <div class="flex gap-2">
                    <button id="bulkDeleteBtn" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors disabled:opacity-50 disabled:cursor-not-allowed hidden">
                        <i class="fas fa-trash mr-1"></i>
                        Hapus Terpilih
                    </button>
                    <button id="refreshBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        <i class="fas fa-sync-alt mr-1"></i>
                        Refresh
                    </button>
                </div>
            </div>
        </div>

        <!-- Recent User Activities -->
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                <span class="mr-2">📝</span>
                Aktivitas Pengguna Terbaru
            </h2>
            <div class="space-y-3 max-h-96 overflow-y-auto" id="activityLogsContainer">
                @forelse($userActivities as $activity)
                    <div class="flex items-start p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors activity-item" data-activity-id="{{ $activity->id }}">
                        <div class="flex-shrink-0 mr-3">
                            <input type="checkbox" class="activity-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $activity->id }}">
                        </div>
                        <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                            <span class="text-blue-600 text-sm">🔔</span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <p class="font-medium text-sm text-gray-800 truncate">
                                        @if($activity->user_id && $activity->user)
                                            {{ $activity->user->name }}
                                        @else
                                            System / Unknown User
                                        @endif
                                    </p>
                                    <p class="text-sm text-gray-600 mt-1 leading-relaxed">{{ $activity->description }}</p>
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">
                                            {{ $activity->action }}
                                        </span>
                                        <span class="text-xs text-gray-500">{{ $activity->created_at->format('d M Y H:i') }}</span>
                                        @if($activity->ip_address)
                                            <span class="text-xs text-gray-400">IP: {{ $activity->ip_address }}</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex-shrink-0 ml-2">
                                    <button class="delete-single-btn text-red-500 hover:text-red-700 p-1 rounded transition-colors" data-activity-id="{{ $activity->id }}" title="Hapus log ini">
                                        <i class="fas fa-trash text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-8 text-gray-500">
                        <p>Tidak ada aktivitas pengguna</p>
                    </div>
                @endforelse
            </div>
            <div class="mt-4">
                {{ $userActivities->links() }}
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100 mb-4">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Konfirmasi Hapus</h3>
                <div class="mt-2 px-7 py-3">
                    <p id="deleteMessage" class="text-sm text-gray-500">Apakah Anda yakin ingin menghapus log aktivitas ini?</p>
                </div>
                <div class="items-center px-4 py-3 flex justify-center gap-3">
                    <button id="cancelDeleteBtn" class="px-4 py-2 bg-gray-500 text-white text-base font-medium rounded-md shadow-sm hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Batal
                    </button>
                    <button id="confirmDeleteBtn" class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                        Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* Responsive styles for mobile devices */
        @media (max-width: 640px) {
            .container {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .grid > div {
                margin-bottom: 1rem;
            }

            .bg-white {
                padding: 1rem;
            }

            .text-2xl {
                font-size: 1.5rem;
            }

            .text-xl {
                font-size: 1.25rem;
            }

            .flex.items-start {
                flex-direction: column;
                align-items: flex-start;
            }

            .flex-shrink-0 {
                margin-bottom: 0.5rem;
            }

            .max-h-96 {
                max-height: 24rem;
            }
        }

        @media (max-width: 768px) {
            .grid-cols-4 {
                grid-template-columns: repeat(2, 1fr);
            }

            .grid-cols-2 {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .grid-cols-4 {
                grid-template-columns: 1fr;
            }

            .text-2xl {
                font-size: 1.25rem;
            }

            .text-xl {
                font-size: 1.125rem;
            }

            .p-6 {
                padding: 1rem;
            }

            .p-4 {
                padding: 0.75rem;
            }
        }

        /* Scrollbar styling */
        .overflow-y-auto::-webkit-scrollbar {
            width: 6px;
        }

        .overflow-y-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .overflow-y-auto::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        /* Hover effects */
        .hover\:bg-gray-100:hover {
            background-color: #f7fafc;
        }

        .hover\:shadow-lg:hover {
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        /* Smooth transitions */
        .transition-colors {
            transition: background-color 0.2s ease-in-out;
        }

        .transition-shadow {
            transition: box-shadow 0.2s ease-in-out;
        }

        /* Loading spinner */
        .spinner {
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            width: 16px;
            height: 16px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let selectedActivities = [];
            let currentDeleteId = null;
            let isBulkDelete = false;

            // CSRF token for AJAX requests
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

            // Select All functionality
            document.getElementById('selectAll').addEventListener('change', function() {
                const checkboxes = document.querySelectorAll('.activity-checkbox');
                checkboxes.forEach(checkbox => {
                    checkbox.checked = this.checked;
                });
                updateSelectedCount();
            });

            // Individual checkbox change
            document.addEventListener('change', function(e) {
                if (e.target.classList.contains('activity-checkbox')) {
                    updateSelectedCount();
                }
            });

            // Update selected count
            function updateSelectedCount() {
                const checkboxes = document.querySelectorAll('.activity-checkbox:checked');
                selectedActivities = Array.from(checkboxes).map(cb => cb.value);
                const count = selectedActivities.length;
                const selectedCountEl = document.getElementById('selectedCount');
                const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');

                selectedCountEl.textContent = `${count} item dipilih`;
                bulkDeleteBtn.classList.toggle('hidden', count === 0);
            }

            // Single delete button click
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-single-btn')) {
                    e.preventDefault();
                    const button = e.target.closest('.delete-single-btn');
                    currentDeleteId = button.getAttribute('data-activity-id');
                    isBulkDelete = false;
                    showDeleteModal('Apakah Anda yakin ingin menghapus log aktivitas ini?');
                }
            });

            // Bulk delete button click
            document.getElementById('bulkDeleteBtn').addEventListener('click', function() {
                if (selectedActivities.length === 0) return;

                isBulkDelete = true;
                const message = `Apakah Anda yakin ingin menghapus ${selectedActivities.length} log aktivitas terpilih?`;
                showDeleteModal(message);
            });

            // Show delete modal
            function showDeleteModal(message) {
                document.getElementById('deleteMessage').textContent = message;
                document.getElementById('deleteModal').classList.remove('hidden');
            }

            // Cancel delete
            document.getElementById('cancelDeleteBtn').addEventListener('click', function() {
                hideDeleteModal();
            });

            // Confirm delete
            document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
                if (isBulkDelete) {
                    deleteBulkActivities();
                } else {
                    deleteSingleActivity(currentDeleteId);
                }
            });

            // Hide delete modal
            function hideDeleteModal() {
                document.getElementById('deleteModal').classList.add('hidden');
                currentDeleteId = null;
                isBulkDelete = false;
            }

            // Delete single activity
            function deleteSingleActivity(activityId) {
                const button = document.querySelector(`[data-activity-id="${activityId}"]`);
                const originalIcon = button.innerHTML;

                // Show loading
                button.innerHTML = '<div class="spinner"></div>';
                button.disabled = true;

                fetch(`{{ route('admin.logs.destroy', ':id') }}`.replace(':id', activityId), {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove the activity item from DOM
                        const activityItem = document.querySelector(`[data-activity-id="${activityId}"]`).closest('.activity-item');
                        activityItem.remove();

                        // Show success message
                        showNotification('Log aktivitas berhasil dihapus', 'success');
                    } else {
                        throw new Error(data.message || 'Gagal menghapus log aktivitas');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification(error.message || 'Gagal menghapus log aktivitas', 'error');
                })
                .finally(() => {
                    // Restore button
                    button.innerHTML = originalIcon;
                    button.disabled = false;
                    hideDeleteModal();
                });
            }

            // Delete bulk activities
            function deleteBulkActivities() {
                const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
                const originalText = bulkDeleteBtn.innerHTML;

                // Show loading
                bulkDeleteBtn.innerHTML = '<div class="spinner"></div> Menghapus...';
                bulkDeleteBtn.disabled = true;

                fetch('{{ route('admin.logs.bulkDestroy') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        ids: selectedActivities
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove selected activities from DOM
                        selectedActivities.forEach(id => {
                            const activityItem = document.querySelector(`[data-activity-id="${id}"]`)?.closest('.activity-item');
                            if (activityItem) activityItem.remove();
                        });

                        // Reset selection
                        document.getElementById('selectAll').checked = false;
                        selectedActivities = [];
                        updateSelectedCount();

                        // Show success message
                        showNotification(data.message || 'Log aktivitas berhasil dihapus', 'success');
                    } else {
                        throw new Error(data.message || 'Gagal menghapus log aktivitas');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification(error.message || 'Gagal menghapus log aktivitas', 'error');
                })
                .finally(() => {
                    // Restore button
                    bulkDeleteBtn.innerHTML = originalText;
                    bulkDeleteBtn.disabled = false;
                    hideDeleteModal();
                });
            }

            // Refresh button
            document.getElementById('refreshBtn').addEventListener('click', function() {
                location.reload();
            });

            // Show notification
            function showNotification(message, type = 'info') {
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 transition-all duration-300 ${
                    type === 'success' ? 'bg-green-500' :
                    type === 'error' ? 'bg-red-500' : 'bg-blue-500'
                } text-white text-sm font-medium`;

                notification.textContent = message;
                document.body.appendChild(notification);

                // Auto remove after 3 seconds
                setTimeout(() => {
                    notification.style.opacity = '0';
                    setTimeout(() => {
                        document.body.removeChild(notification);
                    }, 300);
                }, 3000);
            }

            // Close modal when clicking outside
            document.getElementById('deleteModal').addEventListener('click', function(e) {
                if (e.target === this) {
                    hideDeleteModal();
                }
            });

            // ESC key to close modal
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideDeleteModal();
                }
            });
        });
    </script>
@endsection
