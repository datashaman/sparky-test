import pytest

from app import create_app


@pytest.fixture
def client():
    app = create_app()
    app.config["TESTING"] = True
    with app.test_client() as client:
        yield client


def test_create_product(client):
    response = client.post(
        "/api/products",
        json={"name": "New Thing", "price": 19.99},
    )
    assert response.status_code == 201
    data = response.get_json()
    assert data["data"]["name"] == "New Thing"


def test_create_product_missing_fields(client):
    response = client.post("/api/products", json={"name": "Incomplete"})
    assert response.status_code == 400


def test_get_product(client):
    response = client.get("/api/products/1")
    assert response.status_code == 200
    data = response.get_json()
    assert data["data"]["name"] == "Widget"


def test_get_product_not_found(client):
    response = client.get("/api/products/999")
    assert response.status_code == 404


def test_rate_product(client):
    response = client.post("/api/products/1/rate", json={"rating": 5})
    assert response.status_code == 200


def test_rate_product_invalid(client):
    response = client.post("/api/products/1/rate", json={"rating": 6})
    assert response.status_code == 400
