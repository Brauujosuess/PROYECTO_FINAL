CREATE DATABASE IF NOT EXISTS noticias;
USE noticias;

-- TABLA DE USUARIOS PRIVILEGIADOS
CREATE TABLE IF NOT EXISTS usuarios_privi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    status TINYINT(1) NOT NULL DEFAULT 1,
    usuario VARCHAR(250) NOT NULL,
    contraseña VARCHAR(100) NOT NULL,
    rol TINYINT(1) NOT NULL DEFAULT 1
);

-- TABLA DE NOTICIAS CON LLAVE FORÁNEA
CREATE TABLE IF NOT EXISTS noticia (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titulo VARCHAR(255) NOT NULL,
    intro TEXT NOT NULL,
    texto TEXT NOT NULL,
    img VARCHAR(255),
    categoria VARCHAR(100),
    id_usuario INT NOT NULL,

    CONSTRAINT fk_usuario
        FOREIGN KEY (id_usuario)
        REFERENCES usuarios_privi(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

-- INSERT DEL USUARIO ADMIN
INSERT INTO usuarios_privi (usuario, contraseña, rol)
VALUES ('Braulio', '123', 1);
-- INSERT DE NOTICIAS SOBRE MR. OLYMPIA
INSERT INTO noticia (titulo, intro, texto, img, categoria, id_usuario) VALUES
('Historia del Mr. Olympia',
 'Conoce cómo comenzó el evento de fisicoculturismo más importante del mundo.',
 'El Mr. Olympia fue creado en 1965 por Joe Weider con el propósito de ofrecer una competencia profesional que reuniera a los mejores fisicoculturistas del planeta. Desde entonces, este evento se ha convertido en la máxima referencia dentro del culturismo, dando origen a leyendas como Arnold Schwarzenegger, Ronnie Coleman y Jay Cutler.',
 'mr_olympia_historia.jpg', 'culturismo', 1),

('Arnold Schwarzenegger: Un ícono del Mr. Olympia',
 'Arnold es una de las figuras más reconocidas del fisicoculturismo.',
 'Arnold Schwarzenegger ganó el título de Mr. Olympia en siete ocasiones. Su presencia en el escenario revolucionó la estética del culturismo gracias a su simetría, tamaño muscular y personalidad. Su legado continúa inspirando a atletas de todo el mundo.',
 'arnold_schwarzenegger.jpg', 'culturismo', 1),

('La Evolución del Fisicoculturismo en el Mr. Olympia',
 'El evento ha cambiado a lo largo de los años tanto en categorías como en criterios.',
 'A lo largo de su historia, el Mr. Olympia ha incorporado nuevas categorías como Men’s Physique, Classic Physique y Bikini Fitness, buscando evaluar diferentes estilos y físicos. Esto permitió que más atletas destacaran según sus cualidades y objetivos dentro del deporte.',
 'evolucion_olympia.jpg', 'culturismo', 1),

('Ronnie Coleman: El rey del tamaño',
 'Ronnie es considerado uno de los competidores más grandes en la historia del Mr. Olympia.',
 'Ronnie Coleman obtuvo ocho títulos consecutivos de Mr. Olympia. Su tamaño muscular era sin precedentes, y aún hoy muchos atletas lo ven como una referencia del nivel máximo que se puede alcanzar en el culturismo profesional.',
 'ronnie_coleman.jpg', 'culturismo', 1),

('Classic Physique: La categoría que recuperó la estética',
 'Classic Physique busca cuerpos más armónicos en lugar de solo el tamaño.',
 'La categoría Classic Physique se ha convertido en una de las más populares del Mr. Olympia. Resalta físicos simétricos, estéticos y proporcionados, similares a la época de Frank Zane y Arnold. Gracias a esto, muchos fans consideran que esta categoría devolvió la esencia clásica del culturismo.',
 'classic_physique.jpg', 'culturismo', 1),

('Entrenamiento para llegar al nivel Olympia',
 'Descubre cómo entrenan los atletas que compiten en el evento más grande del mundo.',
 'Los atletas del Mr. Olympia siguen rutinas extremadamente intensas que combinan entrenamiento de peso avanzado, nutrición estricta y descanso controlado. Su preparación puede durar meses y requiere disciplina absoluta para lograr los desarrollos musculares que se presentan en el escenario.',
 'entrenamiento_olympia.jpg', 'fitness', 1),

('Nutrición en el Fisicoculturismo Profesional',
 'La dieta es un factor clave para preparar una competencia como el Olympia.',
 'En el Mr. Olympia, la nutrición es tan importante como el entrenamiento. Los competidores suelen seguir dietas con control preciso de proteínas, carbohidratos y grasas, además de ciclos de carga y descarga para mejorar la definición muscular antes del día del show.',
 'nutricion_olympia.jpg', 'salud', 1);