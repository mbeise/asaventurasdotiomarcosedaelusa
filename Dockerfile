FROM php:8.3-apache

# Instalar extensões PHP necessárias
RUN docker-php-ext-install pdo_sqlite

# Habilitar módulo rewrite do Apache
RUN a2enmod rewrite

# Copiar arquivos do projeto para o diretório web do Apache
COPY . /var/www/html/

# Definir permissões para as pastas de dados e uploads
RUN chown -R www-data:www-data /var/www/html/data /var/www/html/uploads
RUN chmod -R 775 /var/www/html/data /var/www/html/uploads

# Expor a porta 80 (padrão do Apache)
EXPOSE 80
