FROM nvidia/cuda:13.5.0-runtime-ubuntu24.04@sha256:ba4d4e8475ced890fb26f9661daf8dae7cce9827613682eb8b8379c5ecd94eba

RUN apt-get update && apt-get install -y --no-install-recommends \
    python3 python3-venv python3-dev gcc libc6-dev git ca-certificates libgl1 libglib2.0-0 \
    && rm -rf /var/lib/apt/lists/*

RUN python3 -m venv /venv
ENV PATH="/venv/bin:$PATH"

COPY requirements-cu130.txt requirements.txt /tmp/
RUN pip install -r /tmp/requirements-cu130.txt

# renovate: datasource=github-tags depName=Comfy-Org/ComfyUI
ARG COMFYUI_VERSION=v0.46.0
RUN git clone --depth 1 --branch "$COMFYUI_VERSION" https://github.com/Comfy-Org/ComfyUI.git /app \
    && pip install -r /app/requirements.txt -r /tmp/requirements.txt

WORKDIR /app

EXPOSE 8188

ENTRYPOINT ["sh", "-c", "mkdir -p /data/models /data/output /data/input /data/user /data/custom_nodes && exec python main.py --listen 0.0.0.0 --port 8188 --base-directory /data \"$@\"", "comfyui"]
