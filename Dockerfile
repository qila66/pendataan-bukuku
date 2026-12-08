FROM php:8.3-apache

# Install ekstensi mysqli dan pdo_mysql untuk koneksi database
RUN docker-php-ext-install mysqli pdo_mysql

# Copy semua file proyek ke dalam direktori web server Apache
COPY . /var/www/html/

# Atur hak akses folder
RUN chown -R www-data:www-data /var/www/html

# Konfigurasi Apache agar mendengarkan port dinamis dari Railway
RUN sed -i 's/80/${PORT}/g' /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Agar halaman utama langsung membuka file index.php di dalam folder pendataan_buku
RUN echo "DirectoryIndex pendataan_buku/index.php index.php" >> /etc/apache2/apache2.conf
