package handlers

import (
	"encoding/json"
	"net/http"
)

// HealthHandler handles /health requests.
// Returns basic health status.
//
// TODO: Should be expanded to /healthz with dependency checks.
func HealthHandler(w http.ResponseWriter, r *http.Request) {
	if r.Method != http.MethodGet {
		w.WriteHeader(http.StatusMethodNotAllowed)
		return
	}

	// BUG: Missing Content-Type header
	json.NewEncoder(w).Encode(map[string]interface{}{
		"status": "ok",
	})
}
