FROM php:8.2-apache

RUN docker-php-ext-install pdo pdo_mysql mysqli

# Produção é pública (sem Basic Auth) — só ativa os cabeçalhos de segurança do .htaccess.
RUN a2enmod headers
RUN printf '<Directory /var/www/html>\n\tAllowOverride All\n</Directory>\n' > /etc/apache2/conf-available/allow-htaccess.conf \
    && a2enconf allow-htaccess

# Mantém a mesma estrutura de pastas do XAMPP (lsis1/meireles-connect-lsis1_grupo01)
# porque o código tem vários caminhos absolutos escritos a pensar nessa estrutura.
WORKDIR /var/www/html/lsis1/meireles-connect-lsis1_grupo01
COPY . .

RUN echo '<?php header("Location: /lsis1/meireles-connect-lsis1_grupo01/index.php"); ?>' > /var/www/html/index.php

# O Apache corre como www-data; sem isto, uploads (fotos de faturas, peças, perfis) falham com "Permission denied"
RUN chown -R www-data:www-data /var/www/html/lsis1/meireles-connect-lsis1_grupo01/uploads

EXPOSE 80
