#!/usr/bin/env bash
set -euo pipefail
export TZ=America/New_York

for setting in DEPLOY_HOST DEPLOY_USER DEPLOY_PATH DEPLOY_SSH_KEY DEPLOY_KNOWN_HOSTS RUNNER_TEMP; do
  if [[ -z "${!setting:-}" ]]; then
    printf 'Missing required setting: %s\n' "$setting" >&2
    exit 1
  fi
done

DEPLOY_PORT="${DEPLOY_PORT:-22}"
DRY_RUN="${DRY_RUN:-true}"

# These values also appear in SSH configuration and the remote shell command.
[[ "$DEPLOY_HOST" =~ ^[A-Za-z0-9][A-Za-z0-9.-]*$ ]] || { echo 'Invalid server hostname.' >&2; exit 1; }
[[ "$DEPLOY_USER" =~ ^[A-Za-z_][A-Za-z0-9_-]*$ ]] || { echo 'Invalid SSH username.' >&2; exit 1; }
[[ "$DEPLOY_PORT" =~ ^[0-9]{1,5}$ ]] && (( 10#$DEPLOY_PORT >= 1 && 10#$DEPLOY_PORT <= 65535 )) || { echo 'Invalid SSH port.' >&2; exit 1; }
[[ "$DEPLOY_PATH" =~ ^/[A-Za-z0-9_-][A-Za-z0-9_.-]*(/[A-Za-z0-9_-][A-Za-z0-9_.-]*)*/?$ ]] || { echo 'Use an absolute site folder without spaces or dot segments.' >&2; exit 1; }
[[ "$DRY_RUN" == true || "$DRY_RUN" == false ]] || { echo 'DRY_RUN must be true or false.' >&2; exit 1; }

for command in git ssh ssh-keygen rsync; do
  command -v "$command" >/dev/null || { printf 'Required command missing: %s\n' "$command" >&2; exit 1; }
done

umask 077
deploy_temp="$(mktemp -d "$RUNNER_TEMP/eltonchords-deploy.XXXXXX")"
trap 'rm -rf -- "$deploy_temp"' EXIT
mkdir "$deploy_temp/site"

# Git is the source of the upload contents. Include every tracked file,
# including dotfiles, without maintaining a separate deployment filter.
git ls-files --cached -z > "$deploy_temp/tracked-files"
if [[ ! -s "$deploy_temp/tracked-files" ]]; then
  echo 'No tracked files found to deploy.' >&2
  exit 1
fi
rsync -a --from0 --files-from="$deploy_temp/tracked-files" ./ "$deploy_temp/site/"
find "$deploy_temp/site" -type d -exec chmod 755 {} +
find "$deploy_temp/site" -type f -exec chmod u=rwX,go=rX {} +

printf '%s\n' "$DEPLOY_SSH_KEY" > "$deploy_temp/key"
printf '%s\n' "$DEPLOY_KNOWN_HOSTS" > "$deploy_temp/known_hosts"
unset DEPLOY_SSH_KEY DEPLOY_KNOWN_HOSTS
ssh-keygen -y -P '' -f "$deploy_temp/key" >/dev/null

cat > "$deploy_temp/ssh_config" <<EOF
Host eltonchords-deploy
    HostName $DEPLOY_HOST
    User $DEPLOY_USER
    Port $DEPLOY_PORT
    IdentityFile "$deploy_temp/key"
    UserKnownHostsFile "$deploy_temp/known_hosts"
    IdentitiesOnly yes
    BatchMode yes
    StrictHostKeyChecking yes
    ConnectTimeout 20
EOF

# The folder must already exist and be writable. The upload includes tracked
# .htaccess changes, but does not reload Apache or use sudo on the server.
ssh -F "$deploy_temp/ssh_config" eltonchords-deploy "test -d '$DEPLOY_PATH' && test -w '$DEPLOY_PATH'"

options=(-az --delay-updates --itemize-changes --human-readable)
if [[ "$DRY_RUN" == true ]]; then
  options+=(--dry-run)
  echo "$(date '+%Y-%m-%d %H:%M:%S %Z') Previewing website changes."
else
  echo "$(date '+%Y-%m-%d %H:%M:%S %Z') Uploading website files."
fi

# No --delete: files that exist only on the server are preserved.
rsync "${options[@]}" -e "ssh -F '$deploy_temp/ssh_config'" "$deploy_temp/site/" "eltonchords-deploy:${DEPLOY_PATH%/}/"
echo "$(date '+%Y-%m-%d %H:%M:%S %Z') Finished."
