<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Sekolah - Sekolah Unggulan</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #3a6ea5;
            --secondary-color: #004e98;
            --accent-color: #ff6b6b;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #333;
        }

        .bg-primary-custom {
            background-color: var(--primary-color);
        }

        .bg-secondary-custom {
            background-color: var(--secondary-color);
        }

        .text-primary-custom {
            color: var(--primary-color);
        }

        .btn-primary-custom {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        .btn-primary-custom:hover {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
        }

        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('https://images.unsplash.com/photo-1582582621959-48d27397dc69?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 50vh;
            display: flex;
            align-items: center;
            color: white;
            margin-top: 76px;
        }

        .section-padding {
            padding: 80px 0;
        }

        .card-news {
            transition: transform 0.3s, box-shadow 0.3s;
            height: 100%;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .card-news:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
        }

        .news-date {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .news-category {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--primary-color);
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-weight: 700;
        }

        .nav-link {
            font-weight: 500;
        }

        .section-title {
            position: relative;
            margin-bottom: 40px;
            font-weight: 700;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: var(--accent-color);
            margin-top: 15px;
        }

        .filter-btn {
            margin: 5px;
            border-radius: 50px;
            padding: 8px 20px;
        }

        .category-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            z-index: 1;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .pagination .page-link {
            color: var(--primary-color);
        }

        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .news-detail-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1582582621959-48d27397dc69?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            height: 60vh;
            display: flex;
            align-items: center;
            color: white;
            margin-top: 76px;
        }

        .social-share a {
            color: #555;
            font-size: 1.2rem;
            margin-right: 15px;
            transition: color 0.3s;
        }

        .social-share a:hover {
            color: var(--primary-color);
        }

        .related-news {
            transition: all 0.3s;
        }

        .related-news:hover {
            transform: translateX(5px);
        }

        .back-to-news {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .back-to-news:hover {
            color: var(--secondary-color);
            text-decoration: underline;
        }

        .author-info {
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .author-img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 15px;
        }

        .news-tag {
            display: inline-block;
            background-color: #f0f5ff;
            color: var(--primary-color);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 0.85rem;
            margin-right: 10px;
            margin-bottom: 10px;
        }

        .sidebar-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 30px;
        }

        .sidebar-card-header {
            background-color: var(--primary-color);
            color: white;
            padding: 15px 20px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .popular-news-item {
            border-bottom: 1px solid #eee;
            padding: 15px 0;
        }

        .popular-news-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <!-- Navigation Bar -->
    @include('component.welcome.navbar')

    <!-- Hero Section -->
    @include('component.component-news.hero')

    <!-- News Section -->
    @include('component.component-news.news-section')
    
    <!-- Footer -->
    @include('component.welcome.footer')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Custom JS -->
    <script>
        // Filter news by category
        document.querySelectorAll('.filter-btn').forEach(button => {
            button.addEventListener('click', function() {
                // Remove active class from all buttons
                document.querySelectorAll('.filter-btn').forEach(btn => {
                    btn.classList.remove('btn-primary-custom');
                    btn.classList.add('btn-outline-primary');
                });

                // Add active class to clicked button
                this.classList.remove('btn-outline-primary');
                this.classList.add('btn-primary-custom');

                const category = this.textContent.toLowerCase();
                const newsItems = document.querySelectorAll('[data-category]');

                newsItems.forEach(news => {
                    if (category === 'semua') {
                        news.style.display = 'block';
                    } else {
                        if (news.getAttribute('data-category') === category) {
                            news.style.display = 'block';
                        } else {
                            news.style.display = 'none';
                        }
                    }
                });
            });
        });

        // Simple search functionality
        const searchInput = document.querySelector('input[type="text"]');
        const searchButton = document.querySelector('.btn-primary-custom');

        searchButton.addEventListener('click', function() {
            const searchTerm = searchInput.value.toLowerCase();
            const newsItems = document.querySelectorAll('.card-news');

            newsItems.forEach(news => {
                const title = news.querySelector('.card-title').textContent.toLowerCase();
                const description = news.querySelector('.card-text').textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    news.parentElement.style.display = 'block';
                } else {
                    news.parentElement.style.display = 'none';
                }
            });
        });

        // Show news detail when "Baca Selengkapnya" is clicked
        document.querySelectorAll('a[href="#news-detail"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                document.querySelector('#news-detail').classList.remove('d-none');
                window.scrollTo(0, 0);
            });
        });
    </script>
</body>
</html>
