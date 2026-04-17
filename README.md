# SISTEMA INTERNO - ESTUDIO JURÍDICO

## Descripción

Sistema web desarrollado para la gestión interna de un estudio jurídico.
Permite administrar clientes, pagos, reportes y control general del negocio.

---

## Tecnologías utilizadas

* PHP
* MySQL
* HTML, CSS, JavaScript
* Bootstrap
* Hosting: InfinityFree

---

## Demo (opcional)

Si tienes tu sistema online en InfinityFree, puedes colocar aquí el enlace:

```
https://verasteguiabogadospanel.ct.ws/index.php
```

Nota: El acceso está restringido mediante autenticación por razones de seguridad.

---

## Instalación en entorno local

Para ejecutar este proyecto en una computadora local:

### 1. Descargar el proyecto

Clonar o descargar desde GitHub:

```
git clone https://github.com/calaxer013-byte/SISTEMA_INTERNO_ESTUDIO_JURIDICO
```

---

### 2. Instalar servidor local

Se recomienda usar:

* XAMPP
* WAMP

---

### 3. Configurar la base de datos

1. Abrir phpMyAdmin
2. Crear una base de datos (ejemplo: `estudio_juridico`)
3. Importar el archivo `.sql` incluido en el proyecto

---

### 4. Configurar conexión

Editar el archivo:

```
/config/conexion.php
```

Ejemplo:

```php
$host = "localhost";
$user = "root";
$password = "";
$db = "estudio_juridico";
```

---

### 5. Ejecutar el sistema

Colocar el proyecto en la carpeta:

```
htdocs (si usas XAMPP)
```

Abrir en navegador:

```
http://localhost/SISTEMA_INTERNO_ESTUDIO_JURIDICO
```

---

## Credenciales de prueba

No se proporcionan credenciales públicas debido a que el sistema maneja información confidencial.
Se recomienda ejecutar el sistema en entorno local para su evaluación completa.

---

## Estructura del proyecto

```
/config
/assets
/views
/controllers
```

---

## Notas

* El sistema fue desplegado inicialmente en InfinityFree
* Puede requerir ajustes según el entorno local
* El acceso en línea está protegido por autenticación

---

## Autor

Desarrollado por: CESAR ALEXANDER LOPEZ AYALA
