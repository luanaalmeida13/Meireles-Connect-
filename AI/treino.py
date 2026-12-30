import tensorflow as tf

IMG_SIZE = (224, 224)
BATCH_SIZE = 32

dataset = tf.keras.utils.image_dataset_from_directory(
    "dataset",
    image_size=IMG_SIZE,
    batch_size=BATCH_SIZE,
    validation_split=0.2,
    subset="both",
    seed=123
)

treino = dataset[0]
validacao = dataset[1]

classes = treino.class_names

print("Classes:", classes)

base_model = tf.keras.applications.MobileNetV2(
    input_shape=(224, 224, 3),
    include_top=False,
    weights="imagenet"
)

base_model.trainable = False

modelo = tf.keras.Sequential([

    # Escala para [-1,1], compatível com MobileNetV2
    tf.keras.layers.Rescaling(
        1./127.5,
        offset=-1
    ),

    base_model,

    tf.keras.layers.GlobalAveragePooling2D(),

    tf.keras.layers.Dense(
        128,
        activation="relu"
    ),

    tf.keras.layers.Dropout(
        0.3
    ),

    tf.keras.layers.Dense(
        len(classes),
        activation="softmax"
    )
])

modelo.compile(
    optimizer="adam",
    loss="sparse_categorical_crossentropy",
    metrics=["accuracy"]
)

historico = modelo.fit(
    treino,
    validation_data=validacao,
    epochs=10
)

modelo.save(
    "modelos/fogoes.keras"
)

print("Modelo guardado com sucesso!")