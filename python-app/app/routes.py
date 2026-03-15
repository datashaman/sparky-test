from flask import Blueprint, jsonify, request

from .utils import calculate_average

bp = Blueprint("api", __name__, url_prefix="/api")

# In-memory data store
_products = [
    {"id": 1, "name": "Widget", "price": 9.99, "ratings": [4, 5, 3]},
    {"id": 2, "name": "Gadget", "price": 24.99, "ratings": [5, 5, 4, 5]},
    {"id": 3, "name": "Doohickey", "price": 14.99, "ratings": []},
]

_next_id = 4


@bp.route("/products", methods=["GET"])
def list_products():
    """List all products with their average rating."""
    result = []
    for product in _products:
        item = {**product}
        # BUG: calculate_average raises ZeroDivisionError for empty ratings list
        item["avg_rating"] = calculate_average(product["ratings"])
        result.append(item)
    return jsonify({"data": result})


@bp.route("/products/<int:product_id>", methods=["GET"])
def get_product(product_id):
    product = next((p for p in _products if p["id"] == product_id), None)
    if product is None:
        return jsonify({"error": "Product not found"}), 404

    item = {**product}
    item["avg_rating"] = calculate_average(product["ratings"])
    return jsonify({"data": item})


@bp.route("/products", methods=["POST"])
def create_product():
    global _next_id

    data = request.get_json()
    if not data or "name" not in data or "price" not in data:
        return jsonify({"error": "Missing required fields: name, price"}), 400

    product = {
        "id": _next_id,
        "name": data["name"],
        "price": data["price"],
        "ratings": [],
    }
    _next_id += 1
    _products.append(product)

    return jsonify({"data": product}), 201


@bp.route("/products/<int:product_id>/rate", methods=["POST"])
def rate_product(product_id):
    product = next((p for p in _products if p["id"] == product_id), None)
    if product is None:
        return jsonify({"error": "Product not found"}), 404

    data = request.get_json()
    if not data or "rating" not in data:
        return jsonify({"error": "Missing required field: rating"}), 400

    rating = data["rating"]
    if not isinstance(rating, int) or rating < 1 or rating > 5:
        return jsonify({"error": "Rating must be an integer between 1 and 5"}), 400

    product["ratings"].append(rating)

    return jsonify({"data": product}), 200
