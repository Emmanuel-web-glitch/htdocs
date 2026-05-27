class Usuario:
    def __init__(self, nombre, email):
        self.nombre = nombre
        self.email = email

    def mostrar_datos(self):
        print(f"Nombre: {self.nombre}")
        print(f"Email: {self.email}")

    def acceso_sistema(self):
        print("Acceso básico al sistema")

    def saludar(self):
        print(f"Hola, soy {self.nombre}")

    def validar_email(self):
        return "@" in self.email and "." in self.email