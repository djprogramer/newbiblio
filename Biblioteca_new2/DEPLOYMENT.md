# Instrucciones de Deployment - Biblioteca TECBA

## Configuración Requerida

### 1. Base de Datos
- **Nombre**: `bibliot3_biblioteca_nueva`
- **Usuario**: `bibliot3_usuario` (debes crear este usuario)
- **Contraseña:*** Reemplaza 'AQUI_VA_TU_CONTRASEÑA_DE_DB' en los archivos de configuración

### 2. Archivos a Modificar ANTES de subir

#### includes/database.php
```php
$user = 'bibliot3_usuario';
$pass = 'TU_CONTRASEÑA_REAL';
```

#### config_prod.php
```php
define('DB_PASS', 'TU_CONTRASEÑA_REAL');
```

### 3. Permisos de Carpetas (CHMOD)
```bash
# Carpetas que necesitan permisos de escritura
chmod 755 images/
chmod 755 logs/
chmod 644 logs/.htaccess

# Archivos principales
chmod 644 *.php
chmod 644 includes/*.php
```

### 4. Configuración en Hostinger

1. **Subir archivos** al directorio public_html o raíz del dominio
2. **Crear usuario de base de datos** con permisos sobre `bibliot3_biblioteca_nueva`
3. **Verificar versión PHP** (recomendado PHP 8.0+)
4. **Activar extensiones**:
   - PDO MySQL
   - GD (para imágenes)
   - cURL
   - mbstring

### 5. Pasos Post-Deployment

1. **Editar configuración** con credenciales reales
2. **Probar acceso**: https://bibliotecba.com
3. **Verificar logs** si hay errores
4. **Crear usuario administrador** si es necesario

### 6. Verificación de Funcionalidad

- [ ] Página principal carga correctamente
- [ ] Formulario de login funciona
- [ ] Conexión a base de datos establecida
- [ ] Subida de archivos funciona
- [ ] Búsqueda de libros opera

### 7. Seguridad Adicional

- Cambiar contraseñas por defecto
- Verificar que los logs no son accesibles vía web
- Configurar backups automáticos
- Monitorear errores en logs/

### 8. Solución de Problemas Comunes

#### Error 500
- Verificar permisos de archivos
- Revisar logs de errores de Hostinger
- Comprobar sintaxis PHP

#### Conexión a BD fallida
- Verificar credenciales en database.php
- Confirmar que el usuario tiene permisos
- Probar conexión desde phpMyAdmin

#### Imágenes no cargan
- Verificar permisos de carpeta images/
- Comprobar que está en modo 755

## Contacto de Soporte
Si tienes problemas técnicos, revisa los logs en la carpeta `logs/` o contacta al administrador del hosting.
