document.getElementById('search-input').addEventListener('input', function() {
    const query = this.value;
    if (query.length > 2) {
        fetch('search_suggestions.php?query=' + encodeURIComponent(query))
            .then(response => response.json())
            .then(data => {
                const suggestions = document.getElementById('search-suggestions');
                suggestions.innerHTML = '';
                data.forEach(item => {
                    const suggestion = document.createElement('div');
                    suggestion.className = 'suggestion';
                    suggestion.textContent = item.title;
                    suggestion.addEventListener('click', () => {
                        document.getElementById('search-input').value = item.title;
                        suggestions.innerHTML = '';
                    });
                    suggestions.appendChild(suggestion);
                });
            });
    }
}); 