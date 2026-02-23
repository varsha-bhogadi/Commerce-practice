const searchInput = document.getElementById('searchInput');
const searchResults = document.getElementById('searchResults');
const loadingText = document.getElementById('loadingText');
let currentXHR = null;

searchInput.addEventListener('input', function () {
    const query = searchInput.value.trim();

    // Less than 3 characters - clear results
    if (query.length < 3) {
        searchResults.innerHTML = '';
        loadingText.style.display = 'none';
        if (currentXHR) currentXHR.abort();
        return;
    }

    // Block % and _ characters
    if (query.indexOf('%') !== -1 || query.indexOf('_') !== -1) {
        searchResults.innerHTML = '<div class="error-message">Invalid characters! Avoid % or _</div>';
        loadingText.style.display = 'none';
        if (currentXHR) currentXHR.abort();
        return;
    }

    // Show loading and search
    loadingText.style.display = 'block';
    doSearch(query);
});

function doSearch(query) {
    // Cancel previous request
    if (currentXHR) currentXHR.abort();

    // Create XMLHttpRequest
    var xhr = new XMLHttpRequest();
    currentXHR = xhr;

    xhr.open('GET', 'api/search.php?q=' + encodeURIComponent(query), true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
            loadingText.style.display = 'none';
            var data = JSON.parse(xhr.responseText);
            showResults(data);
        }
    };

    xhr.send();
}

function showResults(data) {
    searchResults.innerHTML = '';

    // Error message
    if (!data.success) {
        searchResults.innerHTML = '<div class="error-message">' + data.message + '</div>';
        return;
    }

    // Show products
    if (data.data.length > 0) {
        for (var i = 0; i < data.data.length; i++) {
            var product = data.data[i];

            var html = '<div class="result-item">' +
                '<div>' +
                '<div class="product-name">' + product.name + '</div>' +
                '<div class="product-category">' + product.category + ' • SKU: ' + product.sku + '</div>' +
                '</div>' +
                '<div class="product-price">$' + product.price + '</div>' +
                '</div>';

            searchResults.innerHTML += html;
        }
    } else {
        searchResults.innerHTML = '<div class="no-results">No products found!</div>';
    }
}