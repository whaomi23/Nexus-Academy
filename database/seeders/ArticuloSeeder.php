<?php

namespace Database\Seeders;

use App\Models\Articulo;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticuloSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener usuario de marketing o administrador para asignar como autor
        $autor = User::whereIn('rol', ['marketing', 'administrador'])->first();
        
        if (!$autor) {
            // Si no hay usuario de marketing, crear uno temporal
            $autor = User::first();
        }

        if (!$autor) {
            $this->command->warn('No se encontró ningún usuario para asignar como autor. Por favor, ejecuta primero UserSeeder.');
            return;
        }

        $articulos = [
            [
                'titulo' => 'Introducción a la Inteligencia de Negocios con KIBI',
                'subtitulo' => 'Descubre cómo transformar tus datos en decisiones estratégicas con nuestra plataforma de BI',
                'nivel_dificultad' => 'Básico / Introductorio',
                'categoria' => 'Inteligencia Artificial, Data Science',
                'contenido' => '<p>La Inteligencia de Negocios (BI) se ha convertido en una herramienta esencial para las empresas modernas. En este artículo exploraremos los conceptos fundamentales de BI y cómo KIBI puede ayudarte a transformar tus datos en información valiosa.</p>

## 1. ¿Qué es la Inteligencia de Negocios?

La Inteligencia de Negocios es el proceso de analizar datos empresariales para tomar decisiones informadas. Incluye la recopilación, integración, análisis y presentación de información empresarial.

## 2. Beneficios de implementar BI

- **Toma de decisiones más rápida**: Acceso a información en tiempo real
- **Mejor comprensión del negocio**: Visualización clara de métricas clave
- **Identificación de oportunidades**: Detección de tendencias y patrones
- **Optimización de procesos**: Identificación de cuellos de botella

## 3. Cómo KIBI facilita tu transformación digital

KIBI ofrece una plataforma completa que integra todas las herramientas necesarias para tu estrategia de BI, desde la recopilación de datos hasta la generación de reportes ejecutivos.

Conclusión: La implementación de una solución de BI como KIBI es fundamental para mantenerse competitivo en el mercado actual.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Guía Completa de Análisis de Datos para Principiantes',
                'subtitulo' => 'Aprende los fundamentos del análisis de datos y cómo aplicarlos en tu organización',
                'nivel_dificultad' => 'Fácil',
                'categoria' => 'Data Science, Desarrollo Web',
                'contenido' => '<p>El análisis de datos es una disciplina que combina estadística, programación y conocimiento del dominio para extraer insights valiosos de la información.</p>

## 1. Tipos de análisis de datos

Existen varios tipos de análisis que puedes realizar:

- **Análisis descriptivo**: ¿Qué pasó?
- **Análisis diagnóstico**: ¿Por qué pasó?
- **Análisis predictivo**: ¿Qué podría pasar?
- **Análisis prescriptivo**: ¿Qué deberíamos hacer?

## 2. Herramientas esenciales

Para comenzar en el análisis de datos, necesitas familiarizarte con herramientas como:

- Bases de datos SQL
- Lenguajes de programación (Python, R)
- Herramientas de visualización
- Plataformas de BI como KIBI

## 3. Mejores prácticas

- Define claramente tus objetivos
- Asegura la calidad de tus datos
- Visualiza los resultados de manera clara
- Comunica los hallazgos efectivamente

Conclusión: El análisis de datos es una habilidad cada vez más valiosa en el mundo empresarial moderno.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Seguridad en la Nube: Mejores Prácticas para Empresas',
                'subtitulo' => 'Protege tu información empresarial con estas estrategias de seguridad en la nube',
                'nivel_dificultad' => 'Intermedio',
                'categoria' => 'Ciberseguridad, Cloud Computing',
                'contenido' => '<p>La seguridad en la nube es una preocupación crítica para las empresas que migran sus operaciones a entornos cloud. En este artículo, exploraremos las mejores prácticas para mantener tus datos seguros.</p>

## 1. Fundamentos de seguridad en la nube

La seguridad en la nube requiere un enfoque multicapa que incluya:

- Autenticación y autorización robustas
- Cifrado de datos en tránsito y en reposo
- Monitoreo continuo de amenazas
- Planes de recuperación ante desastres

## 2. Estrategias de protección

### Autenticación multifactor (MFA)

Implementar MFA es esencial para proteger el acceso a tus recursos en la nube. Esto añade una capa adicional de seguridad más allá de las contraseñas.

### Cifrado de datos

Todos los datos sensibles deben estar cifrados tanto cuando se transmiten como cuando se almacenan. Utiliza algoritmos de cifrado robustos y gestiona las claves de manera segura.

## 3. Monitoreo y respuesta

Establece sistemas de monitoreo continuo para detectar actividades sospechosas. Implementa procedimientos de respuesta a incidentes para actuar rápidamente ante cualquier amenaza.

Conclusión: La seguridad en la nube es un proceso continuo que requiere atención constante y actualización de estrategias.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Automatización de Procesos con DevOps',
                'subtitulo' => 'Optimiza tu flujo de trabajo de desarrollo con prácticas DevOps modernas',
                'nivel_dificultad' => 'Intermedio alto',
                'categoria' => 'DevOps, Cloud Computing',
                'contenido' => '<p>DevOps ha revolucionado la forma en que las empresas desarrollan y despliegan software. Este artículo te guiará a través de los conceptos clave y mejores prácticas.</p>

## 1. ¿Qué es DevOps?

DevOps es una cultura y conjunto de prácticas que combina desarrollo de software (Dev) y operaciones de TI (Ops). Su objetivo es acortar el ciclo de vida del desarrollo y proporcionar entrega continua con alta calidad.

## 2. Principios fundamentales

- **Colaboración**: Romper silos entre equipos
- **Automatización**: Reducir trabajo manual repetitivo
- **Integración continua**: Integrar cambios frecuentemente
- **Monitoreo**: Observabilidad completa del sistema

## 3. Herramientas esenciales

- **Control de versiones**: Git, GitHub, GitLab
- **CI/CD**: Jenkins, GitHub Actions, GitLab CI
- **Contenedores**: Docker, Kubernetes
- **Monitoreo**: Prometheus, Grafana

## 4. Implementación práctica

Para implementar DevOps en tu organización:

1. Comienza con pequeños proyectos piloto
2. Automatiza procesos manuales gradualmente
3. Establece métricas de éxito
4. Fomenta la cultura de colaboración

Conclusión: DevOps no es solo herramientas, es una transformación cultural que mejora la eficiencia y calidad del software.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Diseño de Interfaces Modernas: Principios de UI/UX',
                'subtitulo' => 'Crea experiencias de usuario excepcionales con estos principios de diseño',
                'nivel_dificultad' => 'Intermedio',
                'categoria' => 'UI/UX Design, Desarrollo Web',
                'contenido' => '<p>El diseño de interfaces de usuario (UI) y la experiencia de usuario (UX) son fundamentales para el éxito de cualquier aplicación digital. En este artículo exploraremos los principios clave.</p>

## 1. Principios de diseño UI

### Simplicidad

Mantén las interfaces limpias y sin elementos innecesarios. La simplicidad mejora la usabilidad y reduce la carga cognitiva del usuario.

### Consistencia

Usa patrones de diseño consistentes en toda la aplicación. Esto ayuda a los usuarios a aprender y navegar más fácilmente.

## 2. Principios de UX

### Usabilidad

La usabilidad es la facilidad con la que los usuarios pueden usar tu producto. Prioriza la claridad y la eficiencia en cada interacción.

### Accesibilidad

Diseña para todos los usuarios, incluyendo aquellos con discapacidades. Esto no solo es ético, sino que también amplía tu audiencia.

## 3. Proceso de diseño

1. **Investigación**: Entiende a tus usuarios
2. **Wireframing**: Crea estructuras básicas
3. **Prototipado**: Desarrolla versiones interactivas
4. **Testing**: Prueba con usuarios reales
5. **Iteración**: Mejora basándote en feedback

Conclusión: Un buen diseño UI/UX puede marcar la diferencia entre el éxito y el fracaso de un producto digital.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Blockchain: Más Allá de las Criptomonedas',
                'subtitulo' => 'Explora las aplicaciones empresariales de la tecnología blockchain',
                'nivel_dificultad' => 'Avanzado',
                'categoria' => 'Blockchain, Inteligencia Artificial',
                'contenido' => '<p>Blockchain es una tecnología revolucionaria que va mucho más allá de las criptomonedas. Este artículo explora sus aplicaciones empresariales y casos de uso reales.</p>

## 1. Fundamentos de blockchain

Blockchain es un libro mayor distribuido que registra transacciones de manera segura, transparente e inmutable. Cada bloque contiene un hash del bloque anterior, creando una cadena.

## 2. Aplicaciones empresariales

### Cadena de suministro

Blockchain puede rastrear productos desde el origen hasta el consumidor final, proporcionando transparencia completa y reduciendo fraudes.

### Contratos inteligentes

Los contratos inteligentes automatizan la ejecución de acuerdos cuando se cumplen condiciones específicas, reduciendo la necesidad de intermediarios.

### Identidad digital

Blockchain puede proporcionar sistemas de identidad digital seguros y descentralizados, dando a los usuarios control sobre sus datos personales.

## 3. Desafíos y consideraciones

- Escalabilidad de la red
- Consumo de energía
- Regulación y cumplimiento
- Integración con sistemas existentes

Conclusión: Aunque blockchain tiene desafíos, su potencial para transformar procesos empresariales es significativo.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Desarrollo Móvil: Nativas vs Híbridas',
                'subtitulo' => 'Compara las diferentes estrategias de desarrollo móvil y elige la mejor para tu proyecto',
                'nivel_dificultad' => 'Intermedio',
                'categoria' => 'Mobile Development, Desarrollo Web',
                'contenido' => '<p>Al desarrollar una aplicación móvil, una de las decisiones más importantes es elegir entre desarrollo nativo, híbrido o multiplataforma. Este artículo te ayudará a decidir.</p>

## 1. Aplicaciones nativas

Las aplicaciones nativas se desarrollan específicamente para cada plataforma (iOS o Android) usando lenguajes nativos como Swift o Kotlin.

### Ventajas
- Mejor rendimiento
- Acceso completo a características del dispositivo
- Experiencia de usuario nativa

### Desventajas
- Desarrollo más costoso
- Mantenimiento de múltiples codebases
- Tiempo de desarrollo más largo

## 2. Aplicaciones híbridas

Las aplicaciones híbridas usan tecnologías web (HTML, CSS, JavaScript) envueltas en un contenedor nativo.

### Ventajas
- Un solo codebase para múltiples plataformas
- Desarrollo más rápido
- Costos reducidos

### Desventajas
- Rendimiento potencialmente menor
- Limitaciones en acceso a características del dispositivo

## 3. Frameworks multiplataforma

Frameworks como React Native, Flutter y Xamarin permiten desarrollar aplicaciones que se compilan a código nativo.

Conclusión: La elección depende de tus necesidades específicas, presupuesto y requisitos de rendimiento.',
                'status' => 'publicado',
            ],
            [
                'titulo' => 'Internet de las Cosas (IoT) en la Industria 4.0',
                'subtitulo' => 'Descubre cómo IoT está transformando la manufactura y los procesos industriales',
                'nivel_dificultad' => 'Intermedio alto',
                'categoria' => 'IoT, Cloud Computing',
                'contenido' => '<p>El Internet de las Cosas (IoT) está revolucionando la industria manufacturera, creando fábricas inteligentes y procesos optimizados. Este artículo explora las aplicaciones prácticas.</p>

## 1. ¿Qué es IoT en la industria?

IoT en la industria se refiere a la interconexión de dispositivos, sensores y máquinas que recopilan y comparten datos para optimizar procesos industriales.

## 2. Aplicaciones principales

### Monitoreo de equipos

Los sensores IoT pueden monitorear el estado de máquinas en tiempo real, prediciendo fallos antes de que ocurran y reduciendo el tiempo de inactividad.

### Optimización de energía

Los sistemas IoT pueden optimizar el consumo de energía ajustando automáticamente los sistemas según la demanda y las condiciones ambientales.

### Gestión de inventario

Los sensores RFID y otros dispositivos IoT pueden rastrear inventario automáticamente, reduciendo errores y mejorando la eficiencia.

## 3. Desafíos de implementación

- Seguridad de dispositivos conectados
- Integración con sistemas legacy
- Gestión de grandes volúmenes de datos
- Estándares y protocolos

Conclusión: IoT tiene el potencial de transformar completamente la industria manufacturera, pero requiere una planificación cuidadosa y consideración de seguridad.',
                'status' => 'publicado',
            ],
        ];

        foreach ($articulos as $index => $articuloData) {
            // Generar slug único
            $slug = Str::slug($articuloData['titulo']);
            $originalSlug = $slug;
            $counter = 1;
            
            while (Articulo::where('slug', $slug)->exists()) {
                $slug = $originalSlug . '-' . $counter;
                $counter++;
            }

            Articulo::create([
                'titulo' => $articuloData['titulo'],
                'subtitulo' => $articuloData['subtitulo'],
                'nivel_dificultad' => $articuloData['nivel_dificultad'],
                'categoria' => $articuloData['categoria'],
                'contenido' => $articuloData['contenido'],
                'slug' => $slug,
                'status' => $articuloData['status'],
                'autor_id' => $autor->id,
                'created_at' => now()->subDays($index * 2), // Espaciar las fechas
                'updated_at' => now()->subDays($index * 2),
            ]);
        }

        $this->command->info('Se crearon ' . count($articulos) . ' artículos de prueba exitosamente.');
    }
}

