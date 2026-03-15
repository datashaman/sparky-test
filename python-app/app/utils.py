def calculate_average(numbers: list[float]) -> float:
    """
    Calculate the average of a list of numbers.

    BUG: Division by zero when the list is empty.
    Should return 0 or raise a descriptive error.
    """
    total = sum(numbers)
    return total / len(numbers)


def format_currency(amount: float) -> str:
    return f"${amount:,.2f}"


def slugify(text: str) -> str:
    return text.lower().strip().replace(" ", "-")
