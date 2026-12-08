# Stage 1: Build frontend assets with Node.js + Vite
FROM node:20-alpine AS frontend

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci

COPY resources ./resources
COPY public ./public
COPY vite.config.js tailwind.config.js postcss.config.js ./
RUN npm run build

# Stage 2: PHP 8.3 FPM + Nginx + Python3 OpenCV
FROM php:8.3-fpm-bookworm

# Install system dependencies, PHP extensions, Nginx, and Python OpenCV
RUN apt-get update && apt-get install -y --no-install-recommends \
    nginx \
    git \
    unzip \
    curl \
    libpq-dev \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    libgl1 \
    libglib2.0-0 \
    libgomp1 \
    python3 \
    python3-pip \
    python3-numpy \
    && pip3 install --no-cache-dir --break-system-packages rapidocr-onnxruntime \
    && (pip3 uninstall -y --break-system-packages opencv-python || true) \
    && pip3 install --no-cache-dir --break-system-packages --force-reinstall opencv-python-headless \
    && python3 -c "import cv2; from rapidocr_onnxruntime import RapidOCR; RapidOCR(); print('eKYC deps OK')" \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) \
        pdo_pgsql \
        pgsql \
        gd \
        mbstring \
        xml \
        bcmath \
        zip \
        opcache \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files and install PHP dependencies
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-scripts --no-interaction

# Copy application source
COPY . .

# Copy built frontend assets from Stage 1
COPY --from=frontend /app/public/build ./public/build

# Ensure AI model directory exists and download OpenCV ONNX models if missing
RUN mkdir -p storage/app/ai_models && \
    if [ ! -f storage/app/ai_models/face_detection_yunet.onnx ]; then \
        curl -fsSL -o storage/app/ai_models/face_detection_yunet.onnx \
        "https://github.com/opencv/opencv_zoo/raw/main/models/face_detection_yunet/face_detection_yunet_2023mar.onnx"; \
    fi && \
    if [ ! -f storage/app/ai_models/face_recognition_sface.onnx ]; then \
        curl -fsSL -o storage/app/ai_models/face_recognition_sface.onnx \
        "https://github.com/opencv/opencv_zoo/raw/main/models/face_recognition_sface/face_recognition_sface_2021dec.onnx"; \
    fi

# Harden PHP runtime settings for production
RUN printf "expose_php = Off\ndisplay_errors = Off\nlog_errors = On\nsession.cookie_httponly = 1\nsession.use_strict_mode = 1\n" \
    > /usr/local/etc/php/conf.d/security.ini

# Configure Nginx & entrypoint
COPY docker/nginx.conf /etc/nginx/templates/default.conf.template
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh && \
    rm -f /etc/nginx/sites-enabled/default && \
    chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Default environment variables for container runtime
ENV APP_ENV=production \
    APP_DEBUG=false \
    PYTHON_BINARY=python3 \
    PORT=7860

EXPOSE 7860

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
