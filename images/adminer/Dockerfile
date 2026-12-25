FROM adminer:6.3.2-standalone@sha256:9e38317aec122ba839744361d2d05d0ada789a2374973c78692473cb7b3785ae

USER root

# renovate: datasource=github-release-attachments depName=mongodb/mongo-php-driver
ARG MONGODB_VERSION=2.6.0
ARG MONGODB_SHA256=9b7bf8089d09014c4a4b25151424f7304a28e4f90975da54d8d1f63cd2653d29

RUN set -eux; \
    apk add --no-cache libstdc++ openssl; \
    apk add --no-cache --virtual .mongodb-build-deps linux-headers openssl-dev; \
    curl --fail --show-error --silent --location \
        "https://github.com/mongodb/mongo-php-driver/releases/download/${MONGODB_VERSION}/mongodb-${MONGODB_VERSION}.tgz" \
        --output /tmp/mongodb.tgz; \
    echo "${MONGODB_SHA256}  /tmp/mongodb.tgz" | sha256sum -c -; \
    mkdir /tmp/mongodb; \
    tar -xzf /tmp/mongodb.tgz -C /tmp/mongodb --strip-components=1; \
    docker-php-ext-install -j"$(nproc)" /tmp/mongodb; \
    rm -rf /tmp/mongodb /tmp/mongodb.tgz; \
    apk del .mongodb-build-deps; \
    php --ri mongodb

# renovate: datasource=github-release-attachments depName=vrana/adminer
ARG ADMINER_SOURCE_TAG=v6.3.4
ARG ADMINER_SOURCE_SHA256=a8f6f85f82c86d682711d89754647a6c2c6c31b8596d70a7bb2d18e27bb72e2f

# The packaged Adminer needs a compiled driver rather than the source plugin.
RUN set -eux; \
    test "${ADMINER_SOURCE_TAG}" = "v${ADMINER_VERSION}"; \
    curl --fail --show-error --silent --location \
        "https://github.com/vrana/adminer/releases/download/${ADMINER_SOURCE_TAG}/adminer-${ADMINER_VERSION}.zip" \
        --output /tmp/adminer.zip; \
    echo "${ADMINER_SOURCE_SHA256}  /tmp/adminer.zip" | sha256sum -c -; \
    unzip -q /tmp/adminer.zip -d /tmp; \
    cd "/tmp/adminer-${ADMINER_VERSION}"; \
    php compile.php drivers; \
    install -m 644 drivers/mongo.php /var/www/html/plugins/drivers/mongo.php; \
    cd /; \
    rm -rf "/tmp/adminer-${ADMINER_VERSION}" /tmp/adminer.zip

COPY mongo-plugin.php /var/www/html/plugins-enabled/000-mongo.php

USER adminer
