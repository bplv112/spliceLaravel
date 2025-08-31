<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Feedback Tool</title>
    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://unpkg.com/axios/dist/axios.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .fade-enter-active, .fade-leave-active {
            transition: opacity 0.3s ease;
        }
        .fade-enter-from, .fade-leave-to {
            opacity: 0;
        }
        .slide-enter-active, .slide-leave-active {
            transition: all 0.3s ease;
        }
        .slide-enter-from {
            transform: translateX(-100%);
            opacity: 0;
        }
        .slide-leave-to {
            transform: translateX(100%);
            opacity: 0;
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">
    <div id="app">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <h1 class="text-2xl font-bold text-indigo-600">
                                <i class="fas fa-comments mr-2"></i>
                                Feedback Hub
                            </h1>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div v-if="!isAuthenticated" class="flex space-x-2">
                            <button @click="showLoginModal = true" 
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-sign-in-alt mr-2"></i>Login
                            </button>
                            <button @click="showRegisterModal = true" 
                                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                                <i class="fas fa-user-plus mr-2"></i>Register
                            </button>
                        </div>
                        <div v-else class="flex items-center space-x-4">
                            <button @click="showCategoriesModal = true" 
                                    class="bg-purple-600 text-white px-4 py-2 rounded-md hover:bg-purple-700 transition-colors">
                                <i class="fas fa-tags mr-2"></i>Categories
                            </button>
                            <span class="text-gray-700">Welcome, @{{ user.name }}</span>
                            <button @click="logout" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i>Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <!-- Welcome Section -->
            <div v-if="!isAuthenticated" class="text-center py-12">
                <div class="max-w-3xl mx-auto">
                    <h2 class="text-4xl font-bold text-gray-900 mb-4">
                        Welcome to Feedback Hub
                    </h2>
                    <p class="text-xl text-gray-600 mb-8">
                        Share your ideas, report bugs, and help us improve our products. 
                        Your feedback matters to us!
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <i class="fas fa-lightbulb text-3xl text-yellow-500 mb-4"></i>
                            <h3 class="text-lg font-semibold mb-2">Share Ideas</h3>
                            <p class="text-gray-600">Submit feature requests and improvement suggestions</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <i class="fas fa-bug text-3xl text-red-500 mb-4"></i>
                            <h3 class="text-lg font-semibold mb-2">Report Issues</h3>
                            <p class="text-gray-600">Help us identify and fix bugs</p>
                        </div>
                        <div class="bg-white p-6 rounded-lg shadow-md">
                            <i class="fas fa-comments text-3xl text-blue-500 mb-4"></i>
                            <h3 class="text-lg font-semibold mb-2">Collaborate</h3>
                            <p class="text-gray-600">Discuss feedback with other users</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Authenticated Content -->
            <div v-else>
                <!-- Header with Stats -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-2xl font-bold text-gray-900">Feedback Dashboard</h2>
                        <button @click="showFeedbackModal = true" 
                                class="bg-indigo-600 text-white px-6 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>New Feedback
                        </button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-inbox text-blue-500 text-2xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-blue-600">Total Feedback</p>
                                    <p class="text-2xl font-bold text-blue-900">@{{ feedbackStats.total }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-clock text-yellow-500 text-2xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-yellow-600">Open</p>
                                    <p class="text-2xl font-bold text-yellow-900">@{{ feedbackStats.open }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-orange-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-cogs text-orange-500 text-2xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-orange-600">In Progress</p>
                                    <p class="text-2xl font-bold text-orange-900">@{{ feedbackStats.inProgress }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="bg-green-50 p-4 rounded-lg">
                            <div class="flex items-center">
                                <i class="fas fa-check text-green-500 text-2xl mr-3"></i>
                                <div>
                                    <p class="text-sm text-green-600">Resolved</p>
                                    <p class="text-2xl font-bold text-green-900">@{{ feedbackStats.resolved }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input v-model="filters.search" type="text" 
                                   placeholder="Search feedback..." 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select v-model="filters.category_id" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">All Categories</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    @{{ category.name }}
                                </option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select v-model="filters.status" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <option value="">All Status</option>
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                        </div>
                        <div class="flex items-end">
                            <button @click="loadFeedback" 
                                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                                <i class="fas fa-search mr-2"></i>Filter
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Feedback List -->
                <div class="bg-white rounded-lg shadow-md">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Feedback</h3>
                    </div>
                    <div v-if="loading" class="p-6 text-center">
                        <i class="fas fa-spinner fa-spin text-2xl text-indigo-600"></i>
                        <p class="mt-2 text-gray-600">Loading feedback...</p>
                    </div>
                    <div v-else-if="feedback.length === 0" class="p-6 text-center">
                        <i class="fas fa-inbox text-4xl text-gray-400 mb-4"></i>
                        <p class="text-gray-600">No feedback found. Be the first to submit feedback!</p>
                    </div>
                    <div v-else class="divide-y divide-gray-200">
                        <div v-for="item in feedback" :key="item.id" 
                             class="p-6 hover:bg-gray-50 transition-colors cursor-pointer"
                             @click="viewFeedback(item)">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <h4 class="text-lg font-semibold text-gray-900">@{{ item.title }}</h4>
                                        <span :style="{ backgroundColor: item.category.color }" 
                                              class="px-2 py-1 text-xs text-white rounded-full">
                                            @{{ item.category.name }}
                                        </span>
                                        <span :style="{ backgroundColor: item.status_color }" 
                                              class="px-2 py-1 text-xs text-white rounded-full">
                                            @{{ item.status.replace('_', ' ') }}
                                        </span>
                                    </div>
                                    <p class="text-gray-600 mb-3 line-clamp-2">@{{ item.description }}</p>
                                    <div class="flex items-center text-sm text-gray-500 space-x-4">
                                        <span><i class="fas fa-user mr-1"></i>@{{ item.user.name }}</span>
                                        <span><i class="fas fa-calendar mr-1"></i>@{{ formatDate(item.created_at) }}</span>
                                        <span><i class="fas fa-comments mr-1"></i>@{{ item.comments_count || 0 }} comments</span>
                                    </div>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <button @click.stop="editFeedback(item)" 
                                            class="text-indigo-600 hover:text-indigo-800">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click.stop="deleteFeedback(item)" 
                                            class="text-red-600 hover:text-red-800">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pagination -->
                    <div v-if="pagination && pagination.last_page > 1" class="p-6 border-t border-gray-200">
                        <div class="flex justify-center space-x-2">
                            <button @click="changePage(pagination.current_page - 1)" 
                                    :disabled="pagination.current_page === 1"
                                    class="px-3 py-2 border border-gray-300 rounded-md disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <span class="px-3 py-2 text-gray-700">
                                Page @{{ pagination.current_page }} of @{{ pagination.last_page }}
                            </span>
                            <button @click="changePage(pagination.current_page + 1)" 
                                    :disabled="pagination.current_page === pagination.last_page"
                                    class="px-3 py-2 border border-gray-300 rounded-md disabled:opacity-50 disabled:cursor-not-allowed hover:bg-gray-50">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Modals -->
        <!-- Login Modal -->
        <div v-if="showLoginModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                <h3 class="text-2xl font-bold mb-6">Login</h3>
                <form @submit.prevent="login">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input v-model="loginForm.email" type="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input v-model="loginForm.password" type="password" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                            Login
                        </button>
                        <button type="button" @click="showLoginModal = false"
                                class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Register Modal -->
        <div v-if="showRegisterModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                <h3 class="text-2xl font-bold mb-6">Register</h3>
                <form @submit.prevent="register">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input v-model="registerForm.name" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <input v-model="registerForm.email" type="email" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input v-model="registerForm.password" type="password" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input v-model="registerForm.password_confirmation" type="password" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            Register
                        </button>
                        <button type="button" @click="showRegisterModal = false"
                                class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Feedback Modal -->
        <div v-if="showFeedbackModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-2xl font-bold mb-6">@{{ editingFeedback ? 'Edit Feedback' : 'New Feedback' }}</h3>
                <form @submit.prevent="saveFeedback">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input v-model="feedbackForm.title" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select v-model="feedbackForm.category_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="">Select a category</option>
                            <option v-for="category in categories" :key="category.id" :value="category.id">
                                @{{ category.name }}
                            </option>
                        </select>
                    </div>
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea v-model="feedbackForm.description" 
                                  @input="handleFeedbackInput"
                                  @keydown="handleFeedbackKeydown"
                                  rows="6" required
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                  placeholder="Describe your feedback in detail... Use @username to mention someone"></textarea>
                        
                        <!-- User Mention Dropdown for Feedback -->
                        <div v-if="showFeedbackMentionDropdown && mentionSuggestions.length > 0" 
                             class="mention-dropdown absolute z-50 w-64 bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto"
                             :style="{ top: feedbackMentionDropdownPosition.top + 'px', left: feedbackMentionDropdownPosition.left + 'px' }">
                            <div v-for="(user, index) in mentionSuggestions" 
                                 :key="user.id"
                                 @click="selectFeedbackMention(user)"
                                 @mouseenter="selectedMentionIndex = index"
                                 :class="[
                                     'px-3 py-2 cursor-pointer hover:bg-gray-100',
                                     selectedMentionIndex === index ? 'bg-blue-50 border-l-2 border-blue-500' : ''
                                 ]">
                                <div class="flex items-center">
                                    <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">
                                        @{{ user.name.charAt(0).toUpperCase() }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">@{{ user.name }}</div>
                                        <div class="text-sm text-gray-500">@{{ user.email }}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="editingFeedback" class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select v-model="feedbackForm.status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <option value="open">Open</option>
                            <option value="in_progress">In Progress</option>
                            <option value="resolved">Resolved</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                            @{{ editingFeedback ? 'Update' : 'Submit' }}
                        </button>
                        <button type="button" @click="closeFeedbackModal"
                                class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Feedback Detail Modal -->
        <div v-if="showFeedbackDetailModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-start mb-6">
                    <h3 class="text-2xl font-bold">@{{ selectedFeedback.title }}</h3>
                    <button @click="showFeedbackDetailModal = false" 
                            class="text-gray-500 hover:text-gray-700">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <!-- Main Content -->
                    <div class="lg:col-span-2">
                        <div class="bg-gray-50 rounded-lg p-6 mb-6">
                            <div class="flex items-center space-x-3 mb-4">
                                <span :style="{ backgroundColor: selectedFeedback.category.color }" 
                                      class="px-3 py-1 text-sm text-white rounded-full">
                                    @{{ selectedFeedback.category.name }}
                                </span>
                                <span :style="{ backgroundColor: selectedFeedback.status_color }" 
                                      class="px-3 py-1 text-sm text-white rounded-full">
                                    @{{ selectedFeedback.status.replace('_', ' ') }}
                                </span>
                            </div>
                            <p class="text-gray-700 whitespace-pre-wrap">@{{ selectedFeedback.description }}</p>
                            <div class="flex items-center text-sm text-gray-500 mt-4 space-x-4">
                                <span><i class="fas fa-user mr-1"></i>@{{ selectedFeedback.user.name }}</span>
                                <span><i class="fas fa-calendar mr-1"></i>@{{ formatDate(selectedFeedback.created_at) }}</span>
                            </div>
                        </div>

                        <!-- Comments Section -->
                        <div>
                            <h4 class="text-lg font-semibold mb-4">Comments</h4>
                            
                            <!-- Add Comment -->
                            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                                <div v-if="replyingTo" class="mb-3 p-2 bg-blue-50 border border-blue-200 rounded-md">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-blue-700">
                                            <i class="fas fa-reply mr-1"></i>
                                            Replying to @{{ replyingTo.user.name }}
                                        </span>
                                        <button @click="cancelReply" class="text-blue-500 hover:text-blue-700">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </div>
                                </div>
                                <form @submit.prevent="addComment">
                                    <div class="mb-4 relative">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">
                                            @{{ replyingTo ? 'Reply to Comment' : 'Add Comment' }}
                                        </label>
                                        <textarea v-model="commentForm.content" 
                                                  @input="handleCommentInput"
                                                  @keydown="handleCommentKeydown"
                                                  rows="3" required
                                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                                  placeholder="Share your thoughts... Use @username to mention someone"></textarea>
                                        
                                        <!-- User Mention Dropdown -->
                                        <div v-if="showMentionDropdown && mentionSuggestions.length > 0" 
                                             class="mention-dropdown fixed z-[9999] w-64 bg-white border border-gray-300 rounded-md shadow-lg max-h-48 overflow-y-auto"
                                             :style="{ top: mentionDropdownPosition.top + 'px', left: mentionDropdownPosition.left + 'px' }">
                                            <div v-for="(user, index) in mentionSuggestions" 
                                                 :key="user.id"
                                                 @click="selectMention(user)"
                                                 @mouseenter="selectedMentionIndex = index"
                                                 :class="[
                                                     'px-3 py-2 cursor-pointer hover:bg-gray-100',
                                                     selectedMentionIndex === index ? 'bg-blue-50 border-l-2 border-blue-500' : ''
                                                 ]">
                                                <div class="flex items-center">
                                                    <div class="w-8 h-8 bg-indigo-500 rounded-full flex items-center justify-center text-white text-sm font-medium mr-3">
                                                        @{{ user.name.charAt(0).toUpperCase() }}
                                                    </div>
                                                    <div>
                                                        <div class="font-medium text-gray-900">@{{ user.name }}</div>
                                                        <div class="text-sm text-gray-500">@{{ user.email }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex space-x-2">
                                        <button type="submit" 
                                                class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                                            <i class="fas fa-paper-plane mr-2"></i>@{{ replyingTo ? 'Post Reply' : 'Post Comment' }}
                                        </button>
                                        <button v-if="replyingTo" type="button" @click="cancelReply"
                                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                                            Cancel Reply
                                        </button>
                                    </div>
                                </form>
                            </div>

                            <!-- Comments List -->
                            <div v-if="selectedFeedback.comments && selectedFeedback.comments.length > 0" 
                                 class="space-y-4">
                                <div v-for="comment in selectedFeedback.comments.filter(c => !c.parent_id)" :key="comment.id" 
                                     :class="[
                                         'bg-white border rounded-lg p-4',
                                         replyingTo && replyingTo.id === comment.id 
                                             ? 'border-blue-300 bg-blue-50' 
                                             : 'border-gray-200'
                                     ]">
                                    <div class="flex justify-between items-start mb-2">
                                        <div class="flex items-center space-x-2">
                                            <span class="font-semibold text-gray-900">@{{ comment.user.name }}</span>
                                            <span class="text-sm text-gray-500">@{{ formatDate(comment.created_at) }}</span>
                                            <span v-if="replyingTo && replyingTo.id === comment.id" 
                                                  class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                                <i class="fas fa-reply mr-1"></i>Replying
                                            </span>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button @click="quickReply(comment)" 
                                                    class="text-blue-600 hover:text-blue-800 text-sm">
                                                <i class="fas fa-reply mr-1"></i>Reply
                                            </button>
                                            <div v-if="comment.user_id === user.id" class="flex space-x-2">
                                                <button @click="editComment(comment)" 
                                                        class="text-indigo-600 hover:text-indigo-800">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button @click="deleteComment(comment)" 
                                                        class="text-red-600 hover:text-red-800">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="text-gray-700" v-html="comment.formatted_content"></div>
                                    
                                    <!-- Nested Replies -->
                                    <div v-if="getReplies(comment.id).length > 0" class="mt-4 ml-6 space-y-3">
                                        <div v-for="reply in getReplies(comment.id)" :key="reply.id" 
                                             class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                                            <div class="flex justify-between items-start mb-2">
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-semibold text-gray-900 text-sm">@{{ reply.user.name }}</span>
                                                    <span class="text-xs text-gray-500">@{{ formatDate(reply.created_at) }}</span>
                                                    <span v-if="replyingTo && replyingTo.id === reply.id" 
                                                          class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">
                                                        <i class="fas fa-reply mr-1"></i>Replying
                                                    </span>
                                                </div>
                                                <div class="flex space-x-2">
                                                    <button @click="quickReply(reply)" 
                                                            class="text-blue-600 hover:text-blue-800 text-xs">
                                                        <i class="fas fa-reply mr-1"></i>Reply
                                                    </button>
                                                    <div v-if="reply.user_id === user.id" class="flex space-x-2">
                                                        <button @click="editComment(reply)" 
                                                                class="text-indigo-600 hover:text-indigo-800 text-xs">
                                                            <i class="fas fa-edit"></i>
                                                        </button>
                                                        <button @click="deleteComment(reply)" 
                                                                class="text-red-600 hover:text-red-800 text-xs">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="text-gray-700 text-sm" v-html="reply.formatted_content"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-center py-8 text-gray-500">
                                <i class="fas fa-comments text-3xl mb-4"></i>
                                <p>No comments yet. Be the first to comment!</p>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="lg:col-span-1">
                        <div class="bg-gray-50 rounded-lg p-6">
                            <h4 class="text-lg font-semibold mb-4">Feedback Info</h4>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm text-gray-600">Status:</span>
                                    <span :style="{ backgroundColor: selectedFeedback.status_color }" 
                                          class="ml-2 px-2 py-1 text-xs text-white rounded-full">
                                        @{{ selectedFeedback.status.replace('_', ' ') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600">Category:</span>
                                    <span :style="{ backgroundColor: selectedFeedback.category.color }" 
                                          class="ml-2 px-2 py-1 text-xs text-white rounded-full">
                                        @{{ selectedFeedback.category.name }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600">Submitted by:</span>
                                    <span class="ml-2 font-medium">@{{ selectedFeedback.user.name }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600">Created:</span>
                                    <span class="ml-2">@{{ formatDate(selectedFeedback.created_at) }}</span>
                                </div>
                                <div>
                                    <span class="text-sm text-gray-600">Comments:</span>
                                    <span class="ml-2 font-medium">@{{ selectedFeedback.comments ? selectedFeedback.comments.length : 0 }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Management Modal -->
        <div v-if="showCategoriesModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-4xl w-full mx-4 max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold">Manage Categories</h3>
                    <div class="flex space-x-2">
                        <button @click="showAddCategoryModal = true" 
                                class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 transition-colors">
                            <i class="fas fa-plus mr-2"></i>Add Category
                        </button>
                        <button @click="showCategoriesModal = false" 
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            <i class="fas fa-times mr-2"></i>Close
                        </button>
                    </div>
                </div>

                <!-- Categories List -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Color</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="category in categories" :key="category.id">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span :style="{ backgroundColor: category.color }" 
                                              class="w-4 h-4 rounded-full mr-3"></span>
                                        <span class="font-medium text-gray-900">@{{ category.name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">@{{ category.description || 'No description' }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <span :style="{ backgroundColor: category.color }" 
                                              class="w-6 h-6 rounded border border-gray-300 mr-2"></span>
                                        <span class="text-sm text-gray-500">@{{ category.color }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <button @click="editCategory(category)" 
                                            class="text-indigo-600 hover:text-indigo-900 mr-3">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button @click="deleteCategory(category)" 
                                            class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Add/Edit Category Modal -->
        <div v-if="showAddCategoryModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
                <h3 class="text-2xl font-bold mb-6">@{{ editingCategory ? 'Edit Category' : 'Add New Category' }}</h3>
                <form @submit.prevent="saveCategory">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                        <input v-model="categoryForm.name" type="text" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea v-model="categoryForm.description" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500"
                                  placeholder="Optional description..."></textarea>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Color</label>
                        <input v-model="categoryForm.color" type="color" required
                               class="w-full h-12 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div class="flex space-x-3">
                        <button type="submit" 
                                class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 transition-colors">
                            @{{ editingCategory ? 'Update' : 'Create' }}
                        </button>
                        <button type="button" @click="closeCategoryModal"
                                class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="/js/app.js"></script>
</body>
</html>
