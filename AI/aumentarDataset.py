import os
from tensorflow.keras.preprocessing.image import (
    ImageDataGenerator,
    load_img,
    img_to_array
)

PASTA_DATASET = "dataset"

datagen = ImageDataGenerator(
    rotation_range=15,
    width_shift_range=0.1,
    height_shift_range=0.1,
    zoom_range=0.1,
    brightness_range=[0.8, 1.2],
    horizontal_flip=False,
    fill_mode="nearest"
)

for modelo in os.listdir(PASTA_DATASET):

    pasta_modelo = os.path.join(
        PASTA_DATASET,
        modelo
    )

    if not os.path.isdir(pasta_modelo):
        continue

    print(f"\nModelo: {modelo}")

    for ficheiro in os.listdir(pasta_modelo):

        if not ficheiro.lower().endswith(
            (".jpg", ".jpeg", ".png")
        ):
            continue

        caminho = os.path.join(
            pasta_modelo,
            ficheiro
        )

        img = load_img(
            caminho,
            target_size=(224,224)
        )

        x = img_to_array(img)

        x = x.reshape(
            (1,) + x.shape
        )

        contador = 0

        for batch in datagen.flow(
            x,
            batch_size=1,
            save_to_dir=pasta_modelo,
            save_prefix="aug",
            save_format="jpg"
        ):

            contador += 1

            if contador >= 5:
                break

        print(
            ficheiro,
            "->",
            contador,
            "novas imagens"
        )

print("\nDataset aumentado com sucesso!")