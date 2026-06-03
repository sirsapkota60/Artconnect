<form method="get" class="form-inline mb-4">
    <input type="text" name="search" class="form-control mr-2" placeholder="Search artworks" value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
    <select name="category" class="form-control mr-2">
        <option value="">All Categories</option>
        <!-- Populate categories dynamically -->
        <?php foreach ($categories as $category): ?>
            <option value="<?php echo htmlspecialchars($category); ?>" <?php echo (isset($_GET['category']) && $_GET['category'] == $category) ? 'selected' : ''; ?>>
                <?php echo htmlspecialchars($category); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <select name="sort" class="form-control mr-2">
        <option value="">Sort by</option>
        <option value="date_desc" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'date_desc' ? 'selected' : ''; ?>>Newest</option>
        <option value="likes_desc" <?php echo isset($_GET['sort']) && $_GET['sort'] === 'likes_desc' ? 'selected' : ''; ?>>Most Popular</option>
    </select>
    <button type="submit" class="btn btn-primary">Filter</button>
</form> 