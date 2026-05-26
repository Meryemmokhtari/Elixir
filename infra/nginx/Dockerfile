ARG BUILD_ARGUMENT_ENV=dev

FROM nginx:1.25-alpine

ARG BUILD_ARGUMENT_ENV

LABEL maintainer="L'Elisir Project"

COPY ./nginx/conf.d/default.conf /etc/nginx/conf.d/default.conf

EXPOSE 80 443
