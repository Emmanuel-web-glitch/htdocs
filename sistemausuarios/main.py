from admin import Admin
from cliente import Cliente
from invitado import Invitado

usuarios = []

def crear_usuarios():
    admin = Admin("Juan", "juan@admin.com", 1)
    cliente = Cliente("Ana", "ana@gmail.com", 150)
    invitado = Invitado("Luis", "luis@email.com")

    usuarios.append(admin)
    usuarios.append(cliente)
    usuarios.append(invitado)

def mostrar_usuarios():
    for usuario in usuarios:
        print("\n--- Usuario ---")
        usuario.mostrar_datos()
        usuario.saludar()
        
        if usuario.validar_email():
            print("Email válido")
        else:
            print("Email inválido")

        usuario.acceso_sistema()  # POLIMORFISMO

def menu():
    crear_usuarios()
    
    while True:
        print("\n1. Mostrar usuarios")
        print("2. Salir")

        opcion = input("Selecciona una opción: ")

        if opcion == "1":
            mostrar_usuarios()
        elif opcion == "2":
            print("Saliendo...")
            break
        else:
            print("Opción inválida")

menu()