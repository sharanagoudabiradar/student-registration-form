# Runs the website on Render using PHP with Apache
FROM php:8.3-apache

# Indian time for the "Submitted On" date
RUN echo "date.timezone = Asia/Kolkata" > /usr/local/etc/php/conf.d/timezone.ini

# Render tells the app which port to use in the PORT variable
ENV PORT=10000
RUN sed -i 's/80/${PORT}/g' /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

COPY . /var/www/html/
