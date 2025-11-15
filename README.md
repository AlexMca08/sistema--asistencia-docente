# 📚 Sistema de Asistencia Docente - CETPRO

Sistema web para automatizar y optimizar el registro, control y reporte de la asistencia de los docentes en CETPRO, reemplazando el sistema manual actual.

![Dashboard](https://img.shields.io/badge/Laravel-11-red?style=for-the-badge&logo=laravel)
![Livewire](https://img.shields.io/badge/Livewire-3.x-blue?style=for-the-badge&logo=livewire)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-06B6D4?style=for-the-badge&logo=tailwindcss)

## 🚀 Características Principales

- ✅ **Autenticación segura** con roles diferenciados
- 👥 **Gestión completa de docentes** con especialidades
- 📅 **Administración de horarios** por cursos y especialidades  
- ✔️ **Registro de asistencia** con control de puntualidad
- 📊 **Dashboard dinámico** con estadísticas en tiempo real
- 📈 **Reportes avanzados** con exportación Excel/PDF
- 🎨 **Interfaz moderna** con animaciones y efectos

## 🛠️ Stack Tecnológico

- **Backend**: PHP 8.2 + Laravel 11
- **Frontend**: Livewire 3.x + Blade Templates
- **Estilos**: Tailwind CSS + FontAwesome
- **Base de Datos**: MySQL 8.0 / SQLite (desarrollo)
- **Exportación**: Excel, PDF
- **Control de Versiones**: Git + GitHub

## 👤 Usuarios de Prueba

| Rol | Email | Contraseña | Permisos |
|-----|-------|------------|----------|
| **Administrador** | admin@cetpro.edu.pe | admin123 | Acceso completo al sistema |
| **Coordinador** | coordinador@cetpro.edu.pe | coord123 | Gestión académica |
| **Secretaria** | secretaria@cetpro.edu.pe | secret123 | Registro de asistencia |

## ⚡ Instalación Rápida

### 1. Clonar el repositorio
```bash
git clone https://github.com/TU_USUARIO/sistema-asistencia-docente.git
cd sistema-asistencia-docente
```

### 2. Instalar dependencias
```bash
composer install
npm install && npm run build
```

### 3. Configurar entorno
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Configurar base de datos
```bash
php artisan migrate:fresh --seed
```

### 5. Iniciar servidor
```bash
php artisan serve
```

## 🎯 Funcionalidades por Rol

### 👨‍💼 Administrador
- ✅ Acceso completo al sistema
- ✅ Gestión de usuarios y roles
- ✅ Configuración del sistema
- ✅ Reportes avanzados

### 👩‍🏫 Coordinador
- ✅ Gestión de docentes y especialidades
- ✅ Programación de horarios
- ✅ Reportes académicos
- ✅ Control de asistencia

### 👩‍💻 Secretaria
- ✅ Registro de asistencia diaria
- ✅ Consulta de reportes básicos
- ✅ Gestión de permisos

## 📊 Características del Dashboard

- **📈 Estadísticas en tiempo real**
- **🎨 Animaciones suaves y efectos hover**
- **📱 Diseño totalmente responsive**
- **⚡ Actualización dinámica con Livewire**
- **🔍 Filtros avanzados en reportes**

## 👥 Autor

**Sistema desarrollado para CETPRO "Nuestra Señora del Carmen"**

⭐ **¡Si te gusta este proyecto, no olvides darle una estrella!** ⭐
