# shellcheck shell=sh
# Fonction aws : utilise l'AWS CLI installée, sinon son image Docker officielle.
AWS_REGION=${AWS_REGION:-eu-north-1}
AWS_DEFAULT_REGION=$AWS_REGION
AWS_PAGER=
export AWS_REGION AWS_DEFAULT_REGION AWS_PAGER
ECR_REPOSITORY=${ECR_REPOSITORY:-it-hub-ma-dev}
EKS_CLUSTER=${EKS_CLUSTER:-it-hub-ma-dev}

# Identifiants fournis par Jenkins. Sans eux, la session AWS du poste est utilisée.
if [ -n "${AWS_CREDENTIALS_USR:-}" ]; then
    AWS_ACCESS_KEY_ID=$AWS_CREDENTIALS_USR
    # shellcheck disable=SC2153
    AWS_SECRET_ACCESS_KEY=$AWS_CREDENTIALS_PSW
    export AWS_ACCESS_KEY_ID AWS_SECRET_ACCESS_KEY
fi

if ! command -v aws >/dev/null 2>&1; then
    aws() {
        docker run --rm \
            -e AWS_ACCESS_KEY_ID -e AWS_SECRET_ACCESS_KEY -e AWS_SESSION_TOKEN \
            -e AWS_REGION -e AWS_DEFAULT_REGION -e AWS_PAGER \
            "${AWS_CLI_IMAGE:-amazon/aws-cli:2.31.0}" "$@"
    }
fi

ecr_repository_uri() {
    aws ecr describe-repositories --repository-names "$ECR_REPOSITORY" \
        --query 'repositories[0].repositoryUri' --output text
}
