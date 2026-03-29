# Projeto CRUD em PHP com Docker

Aplicacao simples de CRUD com PHP + Apache, executada em containers Docker.
O projeto possui:

- `app/`: interface web
- `api/`: API REST
- `docker-compose.yml`: orquestracao dos servicos
- `Dockerfile`: imagem da aplicacao PHP/Apache

## Requisitos

- [Docker Desktop](https://www.docker.com/products/docker-desktop/) instalado
- Docker Compose (ja incluso no Docker Desktop atual)
- PowerShell (Windows) ou terminal equivalente

## Estrutura dos servicos

O arquivo `docker-compose.yml` sobe 2 servicos:

- `app`: aplicacao PHP/Apache (porta `8080`)
- `mysql`: banco MySQL (porta `3306`)

> Observacao: atualmente a API usa `api/db.json` como armazenamento local para os dados do CRUD.

## Como rodar na propria maquina (desenvolvimento)

No PowerShell, dentro da pasta do projeto:

```cmd
docker-compose up -d --build
```

Depois que os containers subirem:

- App: [http://localhost:8080/app/index.php](http://localhost:8080/app/index.php)
- API (exemplo): [http://localhost:8080//api/users](http://localhost:8080//api/users)

Para parar os containers:

```cmd
docker-compose down
```