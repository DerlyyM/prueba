from docx import Document

# Crear documento
doc = Document()
doc.add_heading('REQUISITOS DE SOFTWARE - AVIS', 0)

# Sección 1: Requisitos Generales
doc.add_heading('1. Requisitos Generales', level=1)
requisitos_generales = [
    'Registro de usuario',
    'Inicio de sesión',
    'Formulario de contacto',
    'Idioma multilingüe',
    'Integración con redes sociales',
    'Contacto del administrador',
    'Tipos de usuario',
    'Fecha de registro',
    'Información renovable',
    'Reporte de problema',
    'Tiempo de carga',
    'Disponibilidad',
    'Seguridad',
    'Compatibilidad',
    'Responsive (adaptable a dispositivos)',
    'Escalabilidad',
    'Mantenimiento',
    'Web optimizada para navegadores',
    'Idioma del contenido'
]
for req in requisitos_generales:
    doc.add_paragraph(f'• {req}', style='List Bullet')

# Sección 2: Usuario
doc.add_heading('2. Requisitos para Usuario', level=1)
requisitos_usuario = [
    'Crear nuevo chat',
    'Historial',
    'Borrar historial',
    'Vaciar el historial',
    'Editar chat',
    'Editar usuario',
    'Cierre de sesión',
    'Cerrar sesión en todos los dispositivos',
    'Cambio de cuenta',
    'Tiempo de respuesta',
    'Ayuda al usuario por soporte',
    'Mantener sesión iniciada',
    'Recibir mensaje',
    'Mostrar respuesta',
    'Mensaje de error',
    'Mensaje de bienvenida',
    'Compartir el chat',
    'Archivar',
    'Fecha de creación del historial',
    'Buscar chat',
    'Eliminar chat',
    'Cancelar',
    'Entrada a config',
]