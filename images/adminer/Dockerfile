FROM adminer:6.3.2-standalone@sha256:e015fdd6b4fbe785851f034c5fa1455faa44cfea66904580cc101a9a24b918e1

USER root

# renovate: datasource=github-release-attachments depName=mongodb/mongo-php-driver
ARG MONGODB_VERSION=2.5.10
ARG MONGODB_SHA256=59a303f897de8cd865f0704ae35cc07ea7dec5b7f59cc674e0e4a2ca79cc4e12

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
ARG ADMINER_SOURCE_TAG=v6.3.2
ARG ADMINER_SOURCE_SHA256=39c09793e915ced1ce296e8640689872f45c4fa3d88b34faf351ae4837663592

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
