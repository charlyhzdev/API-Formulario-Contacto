<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
	title: "Padel Clubs API",
	version: "1.0.0",
	description: "CRUD per a l'entitat Club del projecte Padel."
)]
#[OA\Server(
	url: "http://localhost:8000",
	description: "API Base URL"
)]
#[OA\Schema(
	schema: "Club",
	required: ["name"],
	properties: [
		new OA\Property(property: "id", type: "integer", example: 1),
		new OA\Property(property: "name", type: "string", example: "Club Padel Center"),
		new OA\Property(property: "address", type: "string", nullable: true, example: "C/ Major 12"),
		new OA\Property(property: "city", type: "string", nullable: true, example: "Barcelona"),
		new OA\Property(property: "phone", type: "string", nullable: true, example: "600123456"),
		new OA\Property(property: "email", type: "string", nullable: true, example: "info@club.com"),
		new OA\Property(property: "description", type: "string", nullable: true, example: "Club familiar"),
		new OA\Property(property: "created_at", type: "string", format: "date-time"),
		new OA\Property(property: "updated_at", type: "string", format: "date-time"),
	]
)]
class Clubs
{
	#[OA\Get(
		path: "/api/clubs",
		tags: ["Clubs"],
		summary: "Obtenir tots els clubs",
		responses: [
			new OA\Response(
				response: 200,
				description: "Llista de clubs",
				content: new OA\JsonContent(type: "array", items: new OA\Items(ref: "#/components/schemas/Club"))
			)
		]
	)]
	public function index(): void
	{
	}

	#[OA\Post(
		path: "/api/clubs",
		tags: ["Clubs"],
		summary: "Crear un club",
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				required: ["name"],
				properties: [
					new OA\Property(property: "name", type: "string"),
					new OA\Property(property: "address", type: "string"),
					new OA\Property(property: "city", type: "string"),
					new OA\Property(property: "phone", type: "string"),
					new OA\Property(property: "email", type: "string"),
					new OA\Property(property: "description", type: "string"),
				]
			)
		),
		responses: [
			new OA\Response(
				response: 201,
				description: "Club creat",
				content: new OA\JsonContent(ref: "#/components/schemas/Club")
			),
			new OA\Response(response: 422, description: "Validació fallida")
		]
	)]
	public function store(): void
	{
	}

	#[OA\Get(
		path: "/api/clubs/{id}",
		tags: ["Clubs"],
		summary: "Obtenir un club per ID",
		parameters: [
			new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
		],
		responses: [
			new OA\Response(
				response: 200,
				description: "Club",
				content: new OA\JsonContent(ref: "#/components/schemas/Club")
			),
			new OA\Response(response: 404, description: "No trobat")
		]
	)]
	public function show(): void
	{
	}

	#[OA\Put(
		path: "/api/clubs/{id}",
		tags: ["Clubs"],
		summary: "Actualitzar un club",
		parameters: [
			new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
		],
		requestBody: new OA\RequestBody(
			required: true,
			content: new OA\JsonContent(
				properties: [
					new OA\Property(property: "name", type: "string"),
					new OA\Property(property: "address", type: "string"),
					new OA\Property(property: "city", type: "string"),
					new OA\Property(property: "phone", type: "string"),
					new OA\Property(property: "email", type: "string"),
					new OA\Property(property: "description", type: "string"),
				]
			)
		),
		responses: [
			new OA\Response(
				response: 200,
				description: "Club actualitzat",
				content: new OA\JsonContent(ref: "#/components/schemas/Club")
			),
			new OA\Response(response: 422, description: "Validació fallida"),
			new OA\Response(response: 404, description: "No trobat")
		]
	)]
	public function update(): void
	{
	}

	#[OA\Delete(
		path: "/api/clubs/{id}",
		tags: ["Clubs"],
		summary: "Eliminar un club",
		parameters: [
			new OA\Parameter(name: "id", in: "path", required: true, schema: new OA\Schema(type: "integer"))
		],
		responses: [
			new OA\Response(response: 204, description: "Eliminat"),
			new OA\Response(response: 404, description: "No trobat")
		]
	)]
	public function destroy(): void
	{
	}
}
