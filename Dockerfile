
FROM php:8.4-apache

WORKDIR /var/www/html

# Instala suporte a requisições HTTP via cURL
RUN apt-get update && apt-get install -y libcurl4-openssl-dev \
    && docker-php-ext-install curl \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Copia os arquivos do projeto
COPY . .

# Endereço público da API
ENV API_URL=https://lista-tarefas-2jxj.onrender.com/api/tarefas

EXPOSE 80
