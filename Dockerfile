FROM php:8.4-fpm
LABEL authors="beckman"

# Instalando dependências do sistema e extensões necessárias para o Laravel
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    zip \
    unzip

# Limpando cache do apt para reduzir o tamanho da imagem
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# Instalando extensões do PHP exigidas pelo Laravel
RUN docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd

# Instalando o Composer (gerenciador de dependências do PHP)
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Definindo a pasta de trabalho dentro do container
WORKDIR /var/www

# Copiando os arquivos do projeto para dentro do container
COPY . /var/www
