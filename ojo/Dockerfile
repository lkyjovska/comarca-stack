# Flask servido con gunicorn (servidor de producción, no el de desarrollo)
FROM python:3.13-slim

WORKDIR /app
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

COPY app.py .
COPY templates/ templates/

# No ejecutar como root dentro del contenedor
RUN useradd -r -u 1001 ojo
USER ojo

EXPOSE 5000
CMD ["gunicorn", "-b", "0.0.0.0:5000", "-w", "2", "app:app"]
