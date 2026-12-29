FROM php:8.4-apache

RUN docker-php-ext-install mysqli pdo pdo_mysql

RUN docker-php-ext-install pdo pdo_mysql

WORKDIR /var/www/html

COPY . /var/www/html/

RUN echo "DirectoryIndex index.html.php index.php index.html" >> /etc/apache2/apache2.conf

CMD ["sh", "-c", "echo 'Welcome to Fothebys Auction System'; echo 'Website: http://localhost:8000/templates/customer/index.html.php'; exec apache2-foreground"]