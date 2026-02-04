<?php
// Configuration des produits avec images réelles
$produits = [
    1 => [
        'id' => 1,
        'nom' => 'T-shirt Premium Blanc',
        'prix' => 29.99,
        'description' => 'T-shirt confortable en coton biologique',
        'description_longue' => 'Ce t-shirt premium est fabriqué à partir de coton biologique 100% naturel. Sa coupe moderne et ajustée offre un confort optimal tout au long de la journée. Le tissu respirant assure une sensation de fraîcheur même par temps chaud. Parfait pour un look décontracté ou sport chic.',
        'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Matière: 100% coton biologique',
            'Coupe: Regular fit',
            'Couleur: Blanc',
            'Entretien: Lavable en machine à 30°C',
            'Fabriqué en Europe'
        ],
        'stock' => 50
    ],
    2 => [
        'id' => 2,
        'nom' => 'Jean Slim Denim',
        'prix' => 79.99,
        'description' => 'Jean moderne et élégant coupe slim',
        'description_longue' => 'Ce jean slim en denim de qualité supérieure combine style et confort. Sa coupe ajustée met en valeur la silhouette tout en offrant une grande liberté de mouvement grâce à son élasticité. Le lavage stone-washed lui confère un aspect moderne et tendance.',
        'image' => 'https://images.unsplash.com/photo-1542272454315-7f6d82d0ef9e?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Matière: 98% coton, 2% élasthanne',
            'Coupe: Slim fit',
            'Couleur: Bleu denim',
            'Fermeture: Bouton et zip',
            '5 poches classiques'
        ],
        'stock' => 30
    ],
    3 => [
        'id' => 3,
        'nom' => 'Baskets Sport Running',
        'prix' => 89.99,
        'description' => 'Chaussures de sport ultra confortables',
        'description_longue' => 'Ces baskets de running sont conçues pour les sportifs exigeants. La semelle en mousse haute densité offre un excellent amorti et une restitution d\'énergie optimale. Le mesh respirant garde vos pieds au sec pendant l\'effort. Parfaites pour la course à pied et le fitness.',
        'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Semelle: Mousse haute densité',
            'Tige: Mesh respirant',
            'Maintien: Lacets ajustables',
            'Usage: Running, fitness, marche',
            'Disponible du 36 au 46'
        ],
        'stock' => 45
    ],
    4 => [
        'id' => 4,
        'nom' => 'Veste en Cuir Noir',
        'prix' => 199.99,
        'description' => 'Veste élégante en cuir véritable',
        'description_longue' => 'Cette veste en cuir véritable incarne l\'élégance intemporelle. Confectionnée dans un cuir souple de première qualité, elle se bonifie avec le temps. Sa doublure en polyester assure confort et chaleur. Les multiples poches zippées allient praticité et style.',
        'image' => 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Matière: Cuir véritable',
            'Doublure: Polyester',
            'Couleur: Noir',
            'Fermeture: Zip YKK',
            '4 poches zippées'
        ],
        'stock' => 15
    ],
    5 => [
        'id' => 5,
        'nom' => 'Montre Classique Automatique',
        'prix' => 149.99,
        'description' => 'Montre élégante pour toutes occasions',
        'description_longue' => 'Cette montre automatique allie tradition horlogère et design contemporain. Son mouvement mécanique visible à travers le fond transparent fascine par sa précision. Le bracelet en cuir véritable et le boîtier en acier inoxydable garantissent durabilité et raffinement.',
        'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Mouvement: Automatique',
            'Boîtier: Acier inoxydable 42mm',
            'Bracelet: Cuir véritable',
            'Étanchéité: 50m',
            'Garantie: 2 ans'
        ],
        'stock' => 25
    ],
    6 => [
        'id' => 6,
        'nom' => 'Sac à Dos Urban',
        'prix' => 59.99,
        'description' => 'Sac pratique et spacieux pour le quotidien',
        'description_longue' => 'Ce sac à dos urbain est conçu pour accompagner votre quotidien. Ses multiples compartiments permettent d\'organiser efficacement vos affaires. La poche rembourrée protège votre ordinateur portable jusqu\'à 15 pouces. Le tissu imperméable protège vos affaires de la pluie.',
        'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Capacité: 25 litres',
            'Compartiment laptop: 15 pouces',
            'Matière: Polyester imperméable',
            'Bretelles: Rembourrées ergonomiques',
            'Port USB pour chargement'
        ],
        'stock' => 40
    ],
    7 => [
        'id' => 7,
        'nom' => 'Casquette Baseball Vintage',
        'prix' => 24.99,
        'description' => 'Casquette style vintage ajustable',
        'description_longue' => 'Cette casquette au style vintage apporte une touche décontractée à votre look. Sa visière pré-courbée protège efficacement du soleil. La sangle ajustable à l\'arrière permet un ajustement parfait. Le coton lavé lui confère un aspect patiné très tendance.',
        'image' => 'https://images.unsplash.com/photo-1588850561407-ed78c282e89b?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Matière: Coton lavé',
            'Taille: Ajustable',
            'Visière: Pré-courbée',
            'Style: Vintage',
            'Broderie de qualité'
        ],
        'stock' => 60
    ],
    8 => [
        'id' => 8,
        'nom' => 'Lunettes de Soleil Polarisées',
        'prix' => 69.99,
        'description' => 'Lunettes de soleil protection UV400',
        'description_longue' => 'Ces lunettes de soleil polarisées offrent une protection maximale contre les rayons UV. Les verres polarisés éliminent les reflets et améliorent le contraste pour une vision claire. La monture en acétate de cellulose est légère et résistante. Un étui rigide est inclus.',
        'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=400&h=400&fit=crop',
        'caracteristiques' => [
            'Verres: Polarisés UV400',
            'Monture: Acétate de cellulose',
            'Protection: 100% UV',
            'Style: Unisexe',
            'Avec étui rigide'
        ],
        'stock' => 35
    ]
];
?>
