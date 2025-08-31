// Wait for DOM to be ready
document.addEventListener('DOMContentLoaded', function() {
    // Check if Vue is available
    if (typeof Vue === 'undefined') {
        console.error('Vue.js is not loaded!');
        return;
    }

    const { createApp } = Vue;

    try {
        const app = createApp({
            data() {
                return {
                    // Authentication
                    isAuthenticated: false,
                    user: null,
                    token: localStorage.getItem('token'),

                    // Modals
                    showLoginModal: false,
                    showRegisterModal: false,
                    showFeedbackModal: false,
                    showFeedbackDetailModal: false,
                    showCategoriesModal: false,
                    showAddCategoryModal: false,

                    // Forms
                    loginForm: {
                        email: '',
                        password: ''
                    },
                    registerForm: {
                        name: '',
                        email: '',
                        password: '',
                        password_confirmation: ''
                    },
                    feedbackForm: {
                        title: '',
                        description: '',
                        category_id: '',
                        status: 'open'
                    },
                    commentForm: {
                        content: ''
                    },
                    
                    // Mention dropdown state
                    showMentionDropdown: false,
                    showFeedbackMentionDropdown: false,
                    mentionSuggestions: [],
                    selectedMentionIndex: 0,
                    mentionDropdownPosition: { top: 0, left: 0 },
                    feedbackMentionDropdownPosition: { top: 0, left: 0 },
                    mentionQuery: '',
                    mentionStartIndex: 0,
                    categoryForm: {
                        name: '',
                        description: '',
                        color: '#3B82F6'
                    },

                    // Data
                    feedback: [],
                    categories: [],
                    selectedFeedback: {},
                    editingFeedback: null,
                    editingComment: null,
                    editingCategory: null,
                    replyingTo: null,

                    // Filters and pagination
                    filters: {
                        search: '',
                        category_id: '',
                        status: ''
                    },
                    pagination: null,
                    currentPage: 1,

                    // Loading states
                    loading: false,

                    // Stats
                    feedbackStats: {
                        total: 0,
                        open: 0,
                        inProgress: 0,
                        resolved: 0
                    }
                }
            },

            mounted() {
                console.log('Vue app mounted successfully');
                this.setupAxios();
                this.checkAuth();
                
                // Add click outside handler for mention dropdown
                document.addEventListener('click', this.handleClickOutside);
            },

            beforeUnmount() {
                document.removeEventListener('click', this.handleClickOutside);
            },

            methods: {
                setupAxios() {
                    // Check if axios is available
                    if (typeof axios === 'undefined') {
                        console.error('Axios is not loaded!');
                        return;
                    }

                    // Set base URL
                    axios.defaults.baseURL = '/api';
                    
                    // Add token to requests if available
                    if (this.token) {
                        axios.defaults.headers.common['Authorization'] = `Bearer ${this.token}`;
                    }

                    // Add response interceptor for 401 errors
                    axios.interceptors.response.use(
                        response => response,
                        error => {
                            // Don't trigger logout for logout requests to prevent infinite loops
                            if (error.response && error.response.status === 401 && !error.config.url.includes('/logout')) {
                                this.logout();
                            }
                            return Promise.reject(error);
                        }
                    );
                },

                async checkAuth() {
                    if (this.token) {
                        try {
                            console.log('Checking authentication with token:', this.token.substring(0, 20) + '...');
                            const response = await axios.get('/user');
                            this.user = response.data.user;
                            this.isAuthenticated = true;
                            console.log('Authentication successful for user:', this.user.name);
                            
                            // Load data only after authentication is confirmed
                            this.loadCategories();
                            this.loadFeedback();
                        } catch (error) {
                            console.log('Authentication failed, logging out:', error.message);
                            this.logout();
                        }
                    } else {
                        console.log('No token found, user not authenticated');
                    }
                },

                async register() {
                    try {
                        const response = await axios.post('/register', this.registerForm);
                        this.token = response.data.token;
                        this.user = response.data.user;
                        this.isAuthenticated = true;
                        
                        // Store token in localStorage
                        localStorage.setItem('token', this.token);
                        console.log('Token stored in localStorage:', this.token.substring(0, 20) + '...');
                        
                        this.showRegisterModal = false;
                        this.resetRegisterForm();
                        this.setupAxios();
                        this.loadCategories();
                        this.loadFeedback();
                        this.showNotification('Registration successful!', 'success');
                    } catch (error) {
                        this.showNotification(error.response?.data?.message || 'Registration failed', 'error');
                    }
                },

                async login() {
                    try {
                        const response = await axios.post('/login', this.loginForm);
                        this.token = response.data.token;
                        this.user = response.data.user;
                        this.isAuthenticated = true;
                        
                        // Store token in localStorage
                        localStorage.setItem('token', this.token);
                        console.log('Token stored in localStorage:', this.token.substring(0, 20) + '...');
                        
                        this.showLoginModal = false;
                        this.resetLoginForm();
                        this.setupAxios();
                        this.loadCategories();
                        this.loadFeedback();
                        this.showNotification('Login successful!', 'success');
                    } catch (error) {
                        this.showNotification(error.response?.data?.message || 'Login failed', 'error');
                    }
                },

                async logout() {
                    // Only try to call logout API if we have a token
                    if (this.token) {
                        try {
                            await axios.post('/logout');
                        } catch (error) {
                            // Ignore logout errors - token might already be invalid
                            console.log('Logout API call failed (expected if token is invalid):', error.message);
                        }
                    }
                    
                    // Clear all local state regardless of API call success
                    this.token = null;
                    this.user = null;
                    this.isAuthenticated = false;
                    this.feedback = [];
                    this.showFeedbackDetailModal = false;
                    this.showFeedbackModal = false;
                    this.showCategoriesModal = false;
                    this.showAddCategoryModal = false;
                    localStorage.removeItem('token');
                    delete axios.defaults.headers.common['Authorization'];
                    this.showNotification('Logged out successfully', 'success');
                },

                async loadCategories() {
                    try {
                        const response = await axios.get('/categories');
                        this.categories = response.data.categories;
                    } catch (error) {
                        console.error('Failed to load categories:', error);
                    }
                },

                async loadFeedback() {
                    this.loading = true;
                    try {
                        const params = {
                            page: this.currentPage,
                            ...this.filters
                        };
                        
                        // Remove empty filters
                        Object.keys(params).forEach(key => {
                            if (params[key] === '' || params[key] === null) {
                                delete params[key];
                            }
                        });

                        const response = await axios.get('/feedback', { params });
                        this.feedback = response.data.feedback.data;
                        this.pagination = response.data.feedback;
                        this.calculateStats();
                    } catch (error) {
                        this.showNotification('Failed to load feedback', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                calculateStats() {
                    // This would ideally come from the backend, but we'll calculate it here
                    this.feedbackStats = {
                        total: this.feedback.length,
                        open: this.feedback.filter(f => f.status === 'open').length,
                        inProgress: this.feedback.filter(f => f.status === 'in_progress').length,
                        resolved: this.feedback.filter(f => f.status === 'resolved').length
                    };
                },

                async saveFeedback() {
                    try {
                        if (this.editingFeedback) {
                            await axios.put(`/feedback/${this.editingFeedback.id}`, this.feedbackForm);
                            this.showNotification('Feedback updated successfully!', 'success');
                        } else {
                            await axios.post('/feedback', this.feedbackForm);
                            this.showNotification('Feedback submitted successfully!', 'success');
                        }
                        this.closeFeedbackModal();
                        this.loadFeedback();
                    } catch (error) {
                        this.showNotification(error.response?.data?.message || 'Failed to save feedback', 'error');
                    }
                },

                async deleteFeedback(feedback) {
                    if (!confirm('Are you sure you want to delete this feedback?')) {
                        return;
                    }

                    try {
                        await axios.delete(`/feedback/${feedback.id}`);
                        this.showNotification('Feedback deleted successfully!', 'success');
                        this.loadFeedback();
                    } catch (error) {
                        this.showNotification('Failed to delete feedback', 'error');
                    }
                },

                async viewFeedback(feedback) {
                    try {
                        console.log('Loading feedback details for ID:', feedback.id);
                        const response = await axios.get(`/feedback/${feedback.id}`);
                        console.log('Feedback details response:', response.data);
                        this.selectedFeedback = response.data.feedback;
                        this.showFeedbackDetailModal = true;
                    } catch (error) {
                        console.error('Failed to load feedback details:', error);
                        this.showNotification('Failed to load feedback details', 'error');
                    }
                },

                editFeedback(feedback) {
                    this.editingFeedback = feedback;
                    this.feedbackForm = {
                        title: feedback.title,
                        description: feedback.description,
                        category_id: feedback.category_id,
                        status: feedback.status
                    };
                    this.showFeedbackModal = true;
                },

                async addComment() {
                    try {
                        console.log('Adding comment...', this.commentForm.content);
                        console.log('Selected feedback ID:', this.selectedFeedback.id);
                        
                        const commentData = {
                            content: this.commentForm.content
                        };
                        
                        // If replying to a comment, include the parent_id
                        if (this.replyingTo) {
                            commentData.parent_id = this.replyingTo.id;
                            console.log('Replying to comment ID:', this.replyingTo.id);
                        }
                        
                        console.log('Sending comment data:', commentData);
                        const response = await axios.post(`/feedback/${this.selectedFeedback.id}/comments`, commentData);
                        console.log('Comment response:', response.data);
                        
                        // Add the new comment to the list
                        if (!this.selectedFeedback.comments) {
                            this.selectedFeedback.comments = [];
                        }
                        this.selectedFeedback.comments.push(response.data.comment);
                        
                        this.commentForm.content = '';
                        this.replyingTo = null; // Clear reply state
                        this.showNotification('Comment added successfully!', 'success');
                    } catch (error) {
                        console.error('Comment error:', error.response?.data || error.message);
                        console.error('Error details:', error);
                        this.showNotification(error.response?.data?.message || 'Failed to add comment', 'error');
                    }
                },

                async editComment(comment) {
                    this.editingComment = comment;
                    this.commentForm.content = comment.content;
                },

                quickReply(comment) {
                    // Auto-mention the comment author
                    this.commentForm.content = `@${comment.user.name} `;
                    this.replyingTo = comment;
                    // Focus on the comment textarea
                    setTimeout(() => {
                        const textarea = document.querySelector('textarea[v-model="commentForm.content"]');
                        if (textarea) {
                            textarea.focus();
                            textarea.setSelectionRange(textarea.value.length, textarea.value.length);
                        }
                    }, 100);
                },

                cancelReply() {
                    this.replyingTo = null;
                    this.commentForm.content = '';
                },

                getReplies(commentId) {
                    return this.selectedFeedback.comments.filter(comment => comment.parent_id === commentId);
                },

                // Mention dropdown methods
                handleCommentInput(event) {
                    const textarea = event.target;
                    const cursorPosition = textarea.selectionStart;
                    const text = textarea.value;
                    
                    // Find the last @ symbol before cursor
                    const lastAtIndex = text.lastIndexOf('@', cursorPosition - 1);
                    
                    if (lastAtIndex !== -1 && lastAtIndex < cursorPosition) {
                        // Check if there's a space or newline before the @
                        const beforeAt = text.substring(0, lastAtIndex);
                        const lastSpace = beforeAt.lastIndexOf(' ') !== -1 ? beforeAt.lastIndexOf(' ') : -1;
                        const lastNewline = beforeAt.lastIndexOf('\n') !== -1 ? beforeAt.lastIndexOf('\n') : -1;
                        const lastBreak = Math.max(lastSpace, lastNewline);
                        
                        if (lastBreak < lastAtIndex) {
                            const query = text.substring(lastAtIndex + 1, cursorPosition);
                            
                            // Only show dropdown and search if there's actually a query
                            if (query.trim() !== '') {
                                this.showMentionDropdown = true;
                                this.mentionQuery = query;
                                this.mentionStartIndex = lastAtIndex;
                                this.searchUsers(query);
                                this.positionMentionDropdown(textarea);
                            } else {
                                this.hideMentionDropdown();
                            }
                        } else {
                            this.hideMentionDropdown();
                        }
                    } else {
                        this.hideMentionDropdown();
                    }
                },

                handleCommentKeydown(event) {
                    if (this.showMentionDropdown && this.mentionSuggestions.length > 0) {
                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            this.selectedMentionIndex = Math.min(this.selectedMentionIndex + 1, this.mentionSuggestions.length - 1);
                        } else if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            this.selectedMentionIndex = Math.max(this.selectedMentionIndex - 1, 0);
                        } else if (event.key === 'Enter' || event.key === 'Tab') {
                            event.preventDefault();
                            if (this.mentionSuggestions[this.selectedMentionIndex]) {
                                this.selectMention(this.mentionSuggestions[this.selectedMentionIndex]);
                            }
                        } else if (event.key === 'Escape') {
                            this.hideMentionDropdown();
                        }
                    }
                },

                async searchUsers(query) {
                    try {
                        // Don't search if query is empty or just whitespace
                        if (!query || query.trim() === '') {
                            this.mentionSuggestions = [];
                            return;
                        }
                        
                        const response = await axios.get(`/users/search?query=${encodeURIComponent(query)}`);
                        
                        // Check if response.data.users exists
                        const users = response.data?.users;
                        
                        if (users && Array.isArray(users)) {
                            this.mentionSuggestions = users.filter(user => 
                                user && user.name && user.email &&
                                (user.name.toLowerCase().includes(query.toLowerCase()) ||
                                 user.email.toLowerCase().includes(query.toLowerCase()))
                            );
                        } else {
                            this.mentionSuggestions = [];
                        }
                        this.selectedMentionIndex = 0;
                    } catch (error) {
                        this.mentionSuggestions = [];
                    }
                },

                selectMention(user) {
                    const text = this.commentForm.content || '';
                    const beforeMention = text.substring(0, this.mentionStartIndex);
                    const afterMention = text.substring(this.mentionStartIndex + this.mentionQuery.length + 1);
                    const newText = beforeMention + '@' + user.name + ' ' + afterMention;
                    
                    this.commentForm.content = newText;
                    
                    // Set cursor position after the mention
                    this.$nextTick(() => {
                        const textarea = document.querySelector('textarea[v-model="commentForm.content"]');
                        if (textarea) {
                            const newPosition = this.mentionStartIndex + user.name.length + 2; // +2 for @ and space
                            textarea.setSelectionRange(newPosition, newPosition);
                            textarea.focus();
                        }
                    });
                    
                    this.hideMentionDropdown();
                },

                hideMentionDropdown() {
                    this.showMentionDropdown = false;
                    this.mentionSuggestions = [];
                    this.selectedMentionIndex = 0;
                },

                positionMentionDropdown(textarea) {
                    const rect = textarea.getBoundingClientRect();
                    
                    // Use viewport-relative positioning (getBoundingClientRect already gives viewport coordinates)
                    this.mentionDropdownPosition = {
                        top: rect.bottom + 5, // 5px gap below textarea
                        left: rect.left
                    };
                },

                handleClickOutside(event) {
                    const dropdown = document.querySelector('.mention-dropdown');
                    const commentTextarea = document.querySelector('textarea[v-model="commentForm.content"]');
                    const feedbackTextarea = document.querySelector('textarea[v-model="feedbackForm.description"]');
                    
                    if (this.showMentionDropdown && 
                        !event.target.closest('.mention-dropdown') && 
                        event.target !== commentTextarea) {
                        this.hideMentionDropdown();
                    }
                    
                    if (this.showFeedbackMentionDropdown && 
                        !event.target.closest('.mention-dropdown') && 
                        event.target !== feedbackTextarea) {
                        this.hideFeedbackMentionDropdown();
                    }
                },

                // Feedback mention methods
                handleFeedbackInput(event) {
                    const textarea = event.target;
                    const cursorPosition = textarea.selectionStart;
                    const text = textarea.value;
                    
                    // Find the last @ symbol before cursor
                    const lastAtIndex = text.lastIndexOf('@', cursorPosition - 1);
                    
                    if (lastAtIndex !== -1 && lastAtIndex < cursorPosition) {
                        // Check if there's a space or newline before the @
                        const beforeAt = text.substring(0, lastAtIndex);
                        const lastSpace = beforeAt.lastIndexOf(' ') !== -1 ? beforeAt.lastIndexOf(' ') : -1;
                        const lastNewline = beforeAt.lastIndexOf('\n') !== -1 ? beforeAt.lastIndexOf('\n') : -1;
                        const lastBreak = Math.max(lastSpace, lastNewline);
                        
                        if (lastBreak < lastAtIndex) {
                            const query = text.substring(lastAtIndex + 1, cursorPosition);
                            this.showFeedbackMentionDropdown = true;
                            this.mentionQuery = query;
                            this.mentionStartIndex = lastAtIndex;
                            this.searchUsers(query);
                            this.positionFeedbackMentionDropdown(textarea);
                        } else {
                            this.hideFeedbackMentionDropdown();
                        }
                    } else {
                        this.hideFeedbackMentionDropdown();
                    }
                },

                handleFeedbackKeydown(event) {
                    if (this.showFeedbackMentionDropdown && this.mentionSuggestions.length > 0) {
                        if (event.key === 'ArrowDown') {
                            event.preventDefault();
                            this.selectedMentionIndex = Math.min(this.selectedMentionIndex + 1, this.mentionSuggestions.length - 1);
                        } else if (event.key === 'ArrowUp') {
                            event.preventDefault();
                            this.selectedMentionIndex = Math.max(this.selectedMentionIndex - 1, 0);
                        } else if (event.key === 'Enter' || event.key === 'Tab') {
                            event.preventDefault();
                            if (this.mentionSuggestions[this.selectedMentionIndex]) {
                                this.selectFeedbackMention(this.mentionSuggestions[this.selectedMentionIndex]);
                            }
                        } else if (event.key === 'Escape') {
                            this.hideFeedbackMentionDropdown();
                        }
                    }
                },

                selectFeedbackMention(user) {
                    const textarea = document.querySelector('textarea[v-model="feedbackForm.description"]');
                    if (textarea) {
                        const text = this.feedbackForm.description;
                        const beforeMention = text.substring(0, this.mentionStartIndex);
                        const afterMention = text.substring(this.mentionStartIndex + this.mentionQuery.length + 1);
                        const newText = beforeMention + '@' + user.name + ' ' + afterMention;
                        
                        this.feedbackForm.description = newText;
                        
                        // Set cursor position after the mention
                        this.$nextTick(() => {
                            const newPosition = this.mentionStartIndex + user.name.length + 2; // +2 for @ and space
                            textarea.setSelectionRange(newPosition, newPosition);
                            textarea.focus();
                        });
                    }
                    
                    this.hideFeedbackMentionDropdown();
                },

                hideFeedbackMentionDropdown() {
                    this.showFeedbackMentionDropdown = false;
                    this.mentionSuggestions = [];
                    this.selectedMentionIndex = 0;
                },

                positionFeedbackMentionDropdown(textarea) {
                    const rect = textarea.getBoundingClientRect();
                    const text = textarea.value;
                    const cursorPosition = textarea.selectionStart;
                    
                    // Calculate position based on cursor
                    const beforeCursor = text.substring(0, cursorPosition);
                    const lines = beforeCursor.split('\n');
                    const currentLine = lines[lines.length - 1];
                    
                    // Create a temporary span to measure text width
                    const span = document.createElement('span');
                    span.style.font = window.getComputedStyle(textarea).font;
                    span.style.whiteSpace = 'pre';
                    span.style.position = 'absolute';
                    span.style.visibility = 'hidden';
                    span.textContent = currentLine;
                    document.body.appendChild(span);
                    
                    const textWidth = span.offsetWidth;
                    document.body.removeChild(span);
                    
                    this.feedbackMentionDropdownPosition = {
                        top: rect.top + rect.height + window.scrollY,
                        left: rect.left + Math.min(textWidth, rect.width - 256) + window.scrollX
                    };
                },

                async updateComment() {
                    try {
                        const response = await axios.put(`/comments/${this.editingComment.id}`, {
                            content: this.commentForm.content
                        });
                        
                        // Update the comment in the list
                        const index = this.selectedFeedback.comments.findIndex(c => c.id === this.editingComment.id);
                        if (index !== -1) {
                            this.selectedFeedback.comments[index] = response.data.comment;
                        }
                        
                        this.editingComment = null;
                        this.commentForm.content = '';
                        this.showNotification('Comment updated successfully!', 'success');
                    } catch (error) {
                        this.showNotification('Failed to update comment', 'error');
                    }
                },

                async deleteComment(comment) {
                    if (!confirm('Are you sure you want to delete this comment?')) {
                        return;
                    }

                    try {
                        await axios.delete(`/comments/${comment.id}`);
                        
                        // Remove the comment from the list
                        const index = this.selectedFeedback.comments.findIndex(c => c.id === comment.id);
                        if (index !== -1) {
                            this.selectedFeedback.comments.splice(index, 1);
                        }
                        
                        this.showNotification('Comment deleted successfully!', 'success');
                    } catch (error) {
                        this.showNotification('Failed to delete comment', 'error');
                    }
                },

                changePage(page) {
                    if (page >= 1 && page <= this.pagination.last_page) {
                        this.currentPage = page;
                        this.loadFeedback();
                    }
                },

                closeFeedbackModal() {
                    this.showFeedbackModal = false;
                    this.editingFeedback = null;
                    this.resetFeedbackForm();
                },

                resetLoginForm() {
                    this.loginForm = {
                        email: '',
                        password: ''
                    };
                },

                resetRegisterForm() {
                    this.registerForm = {
                        name: '',
                        email: '',
                        password: '',
                        password_confirmation: ''
                    };
                },

                resetFeedbackForm() {
                    this.feedbackForm = {
                        title: '',
                        description: '',
                        category_id: '',
                        status: 'open'
                    };
                },

                formatDate(dateString) {
                    const date = new Date(dateString);
                    return date.toLocaleDateString('en-US', {
                        year: 'numeric',
                        month: 'short',
                        day: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                },

                showNotification(message, type = 'info') {
                    // Create a simple notification
                    const notification = document.createElement('div');
                    notification.className = `fixed top-4 right-4 p-4 rounded-md shadow-lg z-50 ${
                        type === 'success' ? 'bg-green-500 text-white' :
                        type === 'error' ? 'bg-red-500 text-white' :
                        'bg-blue-500 text-white'
                    }`;
                    notification.textContent = message;
                    
                    document.body.appendChild(notification);
                    
                    setTimeout(() => {
                        notification.remove();
                    }, 3000);
                },

                // Category Management Methods
                async saveCategory() {
                    try {
                        if (this.editingCategory) {
                            const response = await axios.put(`/categories/${this.editingCategory.id}`, this.categoryForm);
                            this.showNotification('Category updated successfully!', 'success');
                        } else {
                            const response = await axios.post('/categories', this.categoryForm);
                            this.categories.push(response.data.category);
                            this.showNotification('Category created successfully!', 'success');
                        }
                        
                        this.closeCategoryModal();
                        this.loadCategories(); // Refresh the categories list
                    } catch (error) {
                        this.showNotification(error.response?.data?.message || 'Failed to save category', 'error');
                    }
                },

                editCategory(category) {
                    this.editingCategory = category;
                    this.categoryForm = {
                        name: category.name,
                        description: category.description || '',
                        color: category.color
                    };
                    this.showAddCategoryModal = true;
                },

                async deleteCategory(category) {
                    if (!confirm('Are you sure you want to delete this category? This action cannot be undone.')) {
                        return;
                    }

                    try {
                        await axios.delete(`/categories/${category.id}`);
                        
                        // Remove the category from the list
                        const index = this.categories.findIndex(c => c.id === category.id);
                        if (index !== -1) {
                            this.categories.splice(index, 1);
                        }
                        
                        this.showNotification('Category deleted successfully!', 'success');
                    } catch (error) {
                        this.showNotification(error.response?.data?.message || 'Failed to delete category', 'error');
                    }
                },

                closeCategoryModal() {
                    this.showAddCategoryModal = false;
                    this.editingCategory = null;
                    this.resetCategoryForm();
                },

                resetCategoryForm() {
                    this.categoryForm = {
                        name: '',
                        description: '',
                        color: '#3B82F6'
                    };
                }
            }
        });

        // Mount the app
        app.mount('#app');
        console.log('Vue app initialized successfully');
    } catch (error) {
        console.error('Error initializing Vue app:', error);
    }
});
