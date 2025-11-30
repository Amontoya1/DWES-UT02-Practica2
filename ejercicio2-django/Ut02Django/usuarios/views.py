
from django.shortcuts import render
import json

def usuario(request):
    # Lista de usuarios en formato JSON
    usuarios_json = [
        """
        {
            "nombre": "Laura",
            "apellidos": "Gómez Pérez",
            "dni": "12345678A",
            "email": "laura.gomez@example.com",
            "telefono": "654321987",
            "edad": 17,
            "pagos": {
                "enero": 20, "febrero": 20, "marzo": 20, "abril": 0,
                "mayo": 20, "junio": 20, "julio": 20, "agosto": 0,
                "septiembre": 20, "octubre": 20, "noviembre": 20, "diciembre": 20
            }
        }
        """,
        """
        {
            "nombre": "Andrea",
            "apellidos": "Montoya",
            "dni": "87654321B",
            "email": "andreamontoya@example.com",
            "telefono": "600123123",
            "edad": 49,
            "pagos": {
                "enero": 120, "febrero": 95, "marzo": 110, "abril": 130,
                "mayo": 105, "junio": 100, "julio": 120, "agosto": 100,
                "septiembre": 105, "octubre": 110, "noviembre": 100, "diciembre": 120
            }
        }
        """
    ]

    usuarios = []

    for u_json in usuarios_json:
        usuario = json.loads(u_json)
        pagos_mensuales = []
        total_pagado = 0
        for mes, cantidad in usuario["pagos"].items():
            estado = "PAGADO" if cantidad > 0 else "PENDIENTE"
            pagos_mensuales.append({"mes": mes.capitalize(), "importe": cantidad, "estado": estado})
            total_pagado += cantidad
        usuario["pagos_mensuales"] = pagos_mensuales
        usuario["total_pagado"] = total_pagado
        usuarios.append(usuario)

    return render(request, "usuario.html", {"usuarios": usuarios})
