
# Stage 1: Build Go application
FROM golang:1.27-alpine AS builder

WORKDIR /app

COPY go.mod ./
COPY main.go ./

RUN CGO_ENABLED=0 GOOS=linux go build -o go-backend .


# Stage 2: Run Go application
FROM alpine:3.22

RUN apk add --no-cache wget

WORKDIR /app

COPY --from=builder /app/go-backend .

EXPOSE 8080

CMD ["./go-backend"]
