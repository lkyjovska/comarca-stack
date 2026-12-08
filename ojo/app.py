"""El Ojo de Sauron - Flask + Redis (+ lectura de MariaDB).

- Redis guarda cuántas veces se ha mirado al Ojo (INCR) y las últimas
  miradas (LPUSH + LTRIM). Es memoria rápida: ideal para contadores.
- MariaDB: el Ojo consulta la tabla de la Comarca para saber quién
  porta el Anillo. Así los dos "mundos" del stack están conectados.
"""
import os
from datetime import datetime

import pymysql
import redis
from flask import Flask, jsonify, render_template, request

app = Flask(__name__)
r = redis.Redis(host=os.getenv("REDIS_HOST", "comarca-redis"), port=6379,
                decode_responses=True, socket_connect_timeout=3)


def consultar_comarca():
    """Devuelve (total de personajes, nombre del portador) o (None, None) si falla."""
    try:
        con = pymysql.connect(host=os.getenv("DB_HOST"), user=os.getenv("DB_USER"),
                              password=os.getenv("DB_PASS"), database=os.getenv("DB_NAME"),
                              connect_timeout=3, charset="utf8mb4")
        with con, con.cursor() as cur:
            cur.execute("SELECT COUNT(*) FROM personajes")
            total = cur.fetchone()[0]
            cur.execute("SELECT nombre FROM personajes WHERE porta_anillo = 1 LIMIT 1")
            fila = cur.fetchone()
        return total, (fila[0] if fila else None)
    except pymysql.MySQLError:
        return None, None


@app.route("/")
def ojo():
    # Detrás de Nginx Proxy Manager la IP real llega en X-Real-IP / X-Forwarded-For
    ip = request.headers.get("X-Real-IP") or request.remote_addr
    hora = datetime.now().strftime("%d/%m/%Y %H:%M:%S")

    miradas = r.incr("ojo:miradas")
    r.lpush("ojo:ultimas", f"{hora} · {ip}")
    r.ltrim("ojo:ultimas", 0, 4)          # solo las 5 últimas
    ultimas = r.lrange("ojo:ultimas", 0, -1)

    total, portador = consultar_comarca()
    return render_template("ojo.html", miradas=miradas, ultimas=ultimas,
                           total=total, portador=portador)


@app.route("/salud")
def salud():
    """Comprobación rápida para Uptime Kuma o curl."""
    estado = {"flask": "ok"}
    try:
        r.ping()
        estado["redis"] = "ok"
    except redis.RedisError:
        estado["redis"] = "caido"
    estado["mariadb"] = "ok" if consultar_comarca()[0] is not None else "caida"
    codigo = 200 if all(v == "ok" for v in estado.values()) else 503
    return jsonify(estado), codigo
