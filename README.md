# Bimos K3s Images

Vendored container images for the Bimos k3s environment.

## Images

| Image | Package | Purpose |
| --- | --- | --- |
| Hermes | `ghcr.io/deezzir/hermes` | Hermes Agent with Kubernetes, PDF, OCR, document conversion, spreadsheet, CSV, JSON (`jq`), YAML (`yq`), and archive tools. |
| ComfyUI | `ghcr.io/deezzir/comfyui` | ComfyUI with PyTorch CUDA 13 support for ARM64 and AMD64. |
| Actual Sync | `ghcr.io/deezzir/actual-sync` | Scheduled Actual Budget sync. |

`kubectl` availability does not grant Kubernetes access. Grant the deployment only the required permissions through its ServiceAccount and RBAC bindings.

## Publishing

GitHub Actions publishes each changed image directory on pushes to `main` for `linux/amd64` and `linux/arm64`. Published images receive:

- `ghcr.io/deezzir/<image>:latest`
- `ghcr.io/deezzir/<image>:main-<commit-timestamp>-<short-sha>`

Run the `Build And Push Images` workflow manually to publish `all` catalog images or a specific image name.

## Dependency Updates

Renovate tracks Docker base-image digests and creates review-only pull requests. It never automerges. Merging an update rebuilds the affected image.
