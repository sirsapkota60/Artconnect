    <footer class="bg-dark text-white mt-5">
        <div class="container py-4">
            <div class="row">
                <div class="col-md-3">
                    <h5>About Us</h5>
                    <p>ArtConnect is a platform for artists to share their work, connect with others, and grow their skills.</p>
                </div>
                <div class="col-md-3">
                    <h5>Sitemap</h5>
                    <ul class="list-unstyled">
                        <li><a href="index.php" class="text-white">Home</a></li>
                        <li><a href="forum.php" class="text-white">Forum</a></li>
                        <li><a href="tutorials.php" class="text-white">Tutorials</a></li>
                        <li><a href="marketplace.php" class="text-white">Marketplace</a></li>
                        <li><a href="events.php" class="text-white">Events</a></li>
                        <li><a href="blog.php" class="text-white">Blog</a></li>
                        <li><a href="profile.php" class="text-white">Profile</a></li>
                        <li><a href="contact.php" class="text-white">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Resources</h5>
                    <ul class="list-unstyled">
                        <li><a href="privacy.php" class="text-white">Privacy Policy</a></li>
                        <li><a href="terms.php" class="text-white">Terms of Service</a></li>
                        <li><a href="faq.php" class="text-white">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5>Follow Us</h5>
                    <ul class="list-unstyled">
                        <li><a href="https://twitter.com/ArtConnect" class="text-white">Twitter</a></li>
                        <li><a href="https://facebook.com/ArtConnect" class="text-white">Facebook</a></li>
                        <li><a href="https://instagram.com/ArtConnect" class="text-white">Instagram</a></li>
                    </ul>
                </div>
            </div>
            <div class="text-center mt-3">
                <p>&copy; <?php echo date('Y'); ?> ArtConnect. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.3/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-daterangepicker/3.0.5/daterangepicker.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-tagsinput/0.8.0/bootstrap-tagsinput.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize date range picker
        $('#dateRange').daterangepicker({
            autoUpdateInput: false,
            locale: {
                cancelLabel: 'Clear'
            }
        });

        // Initialize tag input
        $('#tagInput').tagsinput({
            trimValue: true,
            confirmKeys: [13, 44] // Enter and comma
        });

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();

        // Like button functionality
        $('.like-button').click(function(e) {
            e.preventDefault();
            const button = $(this);
            const artworkId = button.data('artwork-id');
            
            $.post('ajax/like.php', { artwork_id: artworkId }, function(response) {
                if (response.success) {
                    const likeCount = button.find('.like-count');
                    if (response.liked) {
                        button.addClass('liked');
                        likeCount.text(parseInt(likeCount.text()) + 1);
                    } else {
                        button.removeClass('liked');
                        likeCount.text(parseInt(likeCount.text()) - 1);
                    }
                }
            });
        });

        // Comment functionality
        $('.comment-form').submit(function(e) {
            e.preventDefault();
            const form = $(this);
            const artworkId = form.data('artwork-id');
            const comment = form.find('textarea').val();
            
            $.post('ajax/comment.php', {
                artwork_id: artworkId,
                comment: comment
            }, function(response) {
                if (response.success) {
                    // Add the new comment to the list
                    const commentsList = form.closest('.modal-body').find('.comments-list');
                    commentsList.prepend(`
                        <div class="comment mb-2">
                            <strong>${response.username}:</strong>
                            <span>${response.comment}</span>
                            <small class="text-muted d-block">just now</small>
                        </div>
                    `);
                    
                    // Clear the textarea
                    form.find('textarea').val('');
                    
                    // Update the comment count
                    const commentCount = $(`button[data-artwork-id="${artworkId}"]`).find('.comment-count');
                    commentCount.text(parseInt(commentCount.text()) + 1);
                }
            });
        });

        // Filter form submission with history
        $('#filterForm').on('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const queryString = new URLSearchParams(formData).toString();
            history.pushState(null, '', '?' + queryString);
            loadArtworks(queryString);
        });
    });

    // Helper function to load artworks
    function loadArtworks(queryString) {
        $.get('gallery.php?' + queryString, function(data) {
            $('#artworkGrid').html(data);
        });
    }

    // Helper function for time ago
    function timeAgo(datetime) {
        const date = new Date(datetime);
        const now = new Date();
        const seconds = Math.floor((now - date) / 1000);
        
        let interval = Math.floor(seconds / 31536000);
        if (interval >= 1) return interval + ' year' + (interval === 1 ? '' : 's') + ' ago';
        
        interval = Math.floor(seconds / 2592000);
        if (interval >= 1) return interval + ' month' + (interval === 1 ? '' : 's') + ' ago';
        
        interval = Math.floor(seconds / 86400);
        if (interval >= 1) return interval + ' day' + (interval === 1 ? '' : 's') + ' ago';
        
        interval = Math.floor(seconds / 3600);
        if (interval >= 1) return interval + ' hour' + (interval === 1 ? '' : 's') + ' ago';
        
        interval = Math.floor(seconds / 60);
        if (interval >= 1) return interval + ' minute' + (interval === 1 ? '' : 's') + ' ago';
        
        return 'just now';
    }
    </script>
</body>
</html> 