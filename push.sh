#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname -- "${BASH_SOURCE[0]}")"

expected_remote="https://github.com/najalp/simaks.git"
remote_url="$(git remote get-url origin)"
if [[ "$remote_url" != "$expected_remote" && "$remote_url" != "git@github.com:najalp/simaks.git" ]]; then
    printf 'Error: origin points to %s, expected %s\n' "$remote_url" "$expected_remote" >&2
    exit 1
fi

git add -A

if ! git diff --cached --quiet; then
    commit_message="${1:-}"
    if [[ -z "$commit_message" ]]; then
        if [[ ! -t 0 ]]; then
            echo 'Usage: bash push.sh "commit message"' >&2
            exit 2
        fi
        read -r -p "Commit message: " commit_message
    fi

    if [[ -z "$commit_message" ]]; then
        echo "Error: commit message cannot be empty." >&2
        exit 2
    fi

    git commit -m "$commit_message" \
        -m "Co-authored-by: Copilot <223556219+Copilot@users.noreply.github.com>"
fi

git push --all --set-upstream origin
git push --tags origin
