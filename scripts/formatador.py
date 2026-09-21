import customtkinter as ctk

def formatar(tipo):
    texto = caixa_texto.get("1.0", "end-1c")
    caixa_texto.delete("1.0", "end")
    
    if tipo == "maiuscula":
        caixa_texto.insert("1.0", texto.upper())
    elif tipo == "minuscula":
        caixa_texto.insert("1.0", texto.lower())
    elif tipo == "titulo":
        caixa_texto.insert("1.0", texto.title())


def main():
    app = ctk.CTk()
    app.title("Formatador")
    app.geometry("400x250")

    global caixa_texto
    caixa_texto = ctk.CTkTextbox(app, width=360, height=120)
    caixa_texto.pack(pady=15)

    frame_botoes = ctk.CTkFrame(app, fg_color="transparent")
    frame_botoes.pack()

    ctk.CTkButton(frame_botoes, text="MAIÚSCULAS", width=110, command=lambda: formatar("maiuscula")).grid(row=0, column=0, padx=5)
    ctk.CTkButton(frame_botoes, text="minúsculas", width=110, command=lambda: formatar("minuscula")).grid(row=0, column=1, padx=5)
    ctk.CTkButton(frame_botoes, text="Título (1ª Letra)", width=110, command=lambda: formatar("titulo")).grid(row=0, column=2, padx=5)

    app.mainloop()


if __name__ == "__main__":
    main()
