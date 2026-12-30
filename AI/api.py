from fastapi import FastAPI, UploadFile
from fastapi.middleware.cors import CORSMiddleware
from ai_edge_litert.interpreter import Interpreter
from PIL import Image
import numpy as np
import io

app = FastAPI()

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Carregar modelo treinado (TFLite)
interpreter = Interpreter(model_path="modelos/fogoes.tflite")
interpreter.allocate_tensors()
entrada_info = interpreter.get_input_details()[0]
saida_info = interpreter.get_output_details()[0]

# Lista dos modelos
classes = [
    "E 605 X",
    "G 910 X",
    "N 921 X"
]

@app.post("/identificar")
async def identificar(imagem: UploadFile):

    # Ler imagem enviada
    imagem_bytes = await imagem.read()

    # Abrir imagem e converter para RGB
    img = Image.open(
        io.BytesIO(imagem_bytes)
    ).convert("RGB")

    # Redimensionar para o tamanho usado no treino
    img = img.resize((224, 224))

    # Converter para array
    arr = np.array(
        img,
        dtype=np.float32
    )

    # Adicionar dimensão do batch
    arr = np.expand_dims(
        arr,
        axis=0
    )

    # Mostrar formato no terminal
    print("Shape:", arr.shape)

    # Fazer previsão
    interpreter.set_tensor(entrada_info["index"], arr)
    interpreter.invoke()
    resultado = interpreter.get_tensor(saida_info["index"])

    print("Probabilidades:")

    for i, nome in enumerate(classes):
        print(
            nome,
            resultado[0][i]
        )

    print(resultado)

    indice = np.argmax(resultado)

    return {
        "modelo": classes[indice],
        "confianca": float(np.max(resultado)),
        "probabilidades": resultado.tolist()
    }
